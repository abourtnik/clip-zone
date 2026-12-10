<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Video;
use FFMpeg\Coordinate\Dimension;
use FFMpeg\Coordinate\TimeCode;
use FFMpeg\FFMpeg;
use FFMpeg\FFProbe;
use FFMpeg\Format\Audio\Mp3;
use FFMpeg\Format\Video\X264;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class VideoProcessor
{
    public const string VIDEO_EXTENSION = 'mp4';

    private const int THUMB_WIDTH = 720;

    private const int THUMB_HEIGHT = 404;

    public function __construct(
        private readonly FFMpeg $ffmpeg,
        private readonly FFProbe $ffprobe,
        private readonly FilesystemAdapter $localDisk,
    ) {}

    public function getDuration(string $path): float
    {
        return (float) $this->ffprobe->format($path)->get('duration');
    }

    public function getDimensions(string $path): Dimension
    {
        $stream = $this->ffprobe->streams($path)->videos()->first();

        return $stream?->getDimensions()
            ?? throw new RuntimeException("No video stream found in {$path}");
    }

    public function extractImage(string $path, int $milliseconds = 0): ?string
    {
        $filename = Str::ulid().'.jpg';
        $relativePath = Video::THUMBNAIL_FOLDER.'/'.$filename;

        try {
            $frame = $this->ffmpeg->open($path)->frame(TimeCode::fromSeconds($milliseconds / 1000));
            $frame->filters()->custom(sprintf(
                'scale=%1$d:%2$d:force_original_aspect_ratio=decrease,'
                .'pad=%1$d:%2$d:(ow-iw)/2:(oh-ih)/2:color=black',
                self::THUMB_WIDTH,
                self::THUMB_HEIGHT,
            ));

            $frame->save($this->localDisk->path($relativePath));

            return $this->localDisk->exists($relativePath) ? $filename : null;
        } catch (Throwable $e) {
            Log::error('Thumbnail extraction failed', [
                'path' => $path,
                'time' => $milliseconds,
                'exception' => $e,
            ]);

            return null;
        }
    }

    public function convert(string $relativePath): string
    {
        // Already an mp4: nothing to do
        if (strtolower(pathinfo($relativePath, PATHINFO_EXTENSION)) === self::VIDEO_EXTENSION) {
            return $relativePath;
        }

        $newRelative = Video::VIDEO_FOLDER.'/'.pathinfo($relativePath, PATHINFO_FILENAME).'.'.self::VIDEO_EXTENSION;

        if ($this->localDisk->exists($newRelative)) {
            $newRelative = Video::VIDEO_FOLDER.'/'.Str::ulid().'.'.self::VIDEO_EXTENSION;
        }

        $format = new X264('aac', 'libx264');
        $format->setAdditionalParameters(['-movflags', '+faststart']);

        $this->ffmpeg
            ->open($this->localDisk->path($relativePath))
            ->save($format, $this->localDisk->path($newRelative));

        // Sanity check before removing the original
        if (!$this->localDisk->exists($newRelative) || $this->localDisk->size($newRelative) === 0) {
            throw new RuntimeException("Conversion produced no output for {$relativePath}");
        }

        $this->localDisk->delete($relativePath);

        return $newRelative;
    }

    public function hasAudio(string $path): bool
    {
        return $this->ffprobe
            ->streams($path)
            ->audios()
            ->count() > 0;
    }

    public function extractAudio(string $path): string
    {
        $format = (new Mp3)
            ->setAudioKiloBitrate(64)
            ->setAudioChannels(1);

        $filename = Str::ulid().'.mp3';
        $this->localDisk->makeDirectory(Video::AUDIO_FOLDER);

        $this->ffmpeg->open($path)->save($format, $this->localDisk->path(Video::AUDIO_FOLDER.'/'.$filename));

        return $filename;
    }
}
