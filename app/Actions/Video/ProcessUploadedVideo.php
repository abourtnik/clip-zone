<?php

declare(strict_types=1);

namespace App\Actions\Video;

use App\Enums\SubtitleStatus;
use App\Events\Subtitles\SubtitleError;
use App\Events\Video\VideoUploaded;
use App\Integrations\Transcription\TranscriptionContract;
use App\Jobs\GenerateSubtitle;
use App\Jobs\GenerateThumbnail;
use App\Models\Subtitle;
use App\Models\Thumbnail;
use App\Models\Video;
use App\Services\FileMerger;
use App\Services\VideoProcessor;
use Illuminate\Bus\Batch;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

readonly class ProcessUploadedVideo
{
    public function __construct(
        private VideoProcessor $videoProcessor,
        private FilesystemAdapter $localDisk,
        private TranscriptionContract $transcriptionService,
    ) {}

    public function execute(Video $video, string $folder, string $extension): void
    {
        $mergedVideoPath = $this->mergeChunkFiles($folder, $extension);

        $originalMimeType = $this->localDisk->mimeType($mergedVideoPath);

        $videoPath = $this->convertToMP4($mergedVideoPath);

        $duration = $this->updateVideo($video, $videoPath, $originalMimeType);

        $jobs = [
            ...$this->generateThumbnailJobs($video, $duration),
        ];

        if ($subtitleJob = $this->generateDefaultSubtitleJob($video)) {
            $jobs[] = $subtitleJob;
        }

        Bus::batch($jobs)
            ->name("ProcessVideos : {$video->id}")
            ->allowFailures()
            ->then(function (Batch $batch) use ($videoPath) {
                self::cleanupLocalCopy($videoPath);
            })
            ->dispatch();

        VideoUploaded::dispatch($video);
    }

    private function generateDefaultSubtitleJob(Video $video): ?GenerateSubtitle
    {
        if (!$this->transcriptionService->shouldCreateDefaultSubtitle($video->user)) {
            return null;
        }

        /** @var Subtitle|null $generatedSubtitle */
        $generatedSubtitle = $video->subtitles()
            ->where('status', SubtitleStatus::PENDING)
            ->whereNull('provider_id')
            ->first();

        if (is_null($generatedSubtitle)) {
            return null;
        }

        // No audio track: nothing to transcribe
        if (!$this->videoProcessor->hasAudio($video->absolute_local_path)) {
            $generatedSubtitle->update(['status' => SubtitleStatus::NO_AUDIO]);
            SubtitleError::dispatch($generatedSubtitle);

            return null;
        }

        return new GenerateSubtitle($video, $generatedSubtitle);
    }

    private function mergeChunkFiles(string $folder, string $extension): string
    {
        $chunkPath = Video::CHUNK_FOLDER.'/'.$folder;

        $chunks = $this->localDisk->files($chunkPath);

        if ($chunks === []) {
            throw new RuntimeException("No chunks found in {$chunkPath}");
        }

        // Sort the chunk order
        natcasesort($chunks);

        $path = Video::VIDEO_FOLDER.'/'.Str::ulid().'.'.$extension;

        $fileMerger = new FileMerger($this->localDisk->path($path));

        // Append each chunk file
        foreach ($chunks as $chunk) {
            $fileMerger->appendFile($this->localDisk->path($chunk));
        }

        $fileMerger->close();

        $this->localDisk->deleteDirectory($chunkPath);

        return $path;
    }

    private function convertToMP4(string $path): string
    {
        // Convert video to mp4 and remove original
        $convertedPath = $this->videoProcessor->convert($path);

        if (config('filesystems.default') === 's3') {
            $this->localDisk->copyToDisk('s3', $convertedPath, $convertedPath);
        }

        return $convertedPath;
    }

    private function generateThumbnailJobs(Video $video, float $duration): array
    {
        $timecodes = $this->thumbnailTimecodes($duration);

        return $video->thumbnails()
            ->orderBy('id')
            ->get()
            ->take(count($timecodes))
            ->values()
            ->map(fn (Thumbnail $thumbnail, int $index) => new GenerateThumbnail(
                thumbnail: $thumbnail,
                milliseconds: $timecodes[$index],
                isActive: $index === 0,
            ))
            ->all();
    }

    private function updateVideo(Video $video, string $path, string|false $originalMimeType): float
    {
        $filePath = $this->localDisk->path($path);

        $duration = $this->videoProcessor->getDuration($filePath);

        $video->update([
            'file' => pathinfo($path, PATHINFO_BASENAME),
            'duration' => (int) round($duration),
            'original_mimetype' => $originalMimeType ?: null,
            'size' => $this->localDisk->size($path),
            'is_short' => $this->isShort($duration, $filePath),
            'uploaded_at' => now(),
        ]);

        return $duration;
    }

    private function isShort(float $duration, string $path): bool
    {
        if ($duration > 60) {
            return false;
        }

        $videoDimensions = $this->videoProcessor->getDimensions($path);

        return $videoDimensions->getWidth() < $videoDimensions->getHeight();
    }

    private function thumbnailTimecodes(float $durationSeconds): array
    {
        $durationMs = max(0, (int) round($durationSeconds * 1000));

        if ($durationMs < 1000) {
            return [0, 0, 0];
        }

        $margin = intdiv($durationMs, 10);

        return [
            min(1000, $margin),
            intdiv($durationMs, 2),
            $durationMs - min(500, $margin),
        ];
    }

    private static function cleanupLocalCopy(string $path): void
    {
        $deleteLocalCopy = config('filesystems.default') === 's3';

        if ($deleteLocalCopy && Storage::disk('s3')->exists($path)) {
            Storage::disk('local')->delete($path);
        }
    }
}
