<?php

namespace App\Jobs;

use App\Enums\SubtitleStatus;
use App\Events\Subtitles\SubtitleError;
use App\Integrations\Transcription\TranscriptionContract;
use App\Models\Subtitle;
use App\Models\Video;
use App\Services\VideoProcessor;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\Attributes\Timeout;
use Illuminate\Queue\Attributes\Tries;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Throwable;

#[Tries(1)]
#[Timeout(300)] // 5 mn
class GenerateSubtitle implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Video $video,
        public Subtitle $subtitle,
    ) {
        $this->onQueue('heavy');
    }

    public function handle(
        TranscriptionContract $transcriptionService,
        VideoProcessor $videoProcessor
    ): void {
        $audioFilePath = $this->extractAudio($videoProcessor);

        $fileUrl = $transcriptionService->uploadFile(Storage::disk('local')->path($audioFilePath));
        $this->subtitle->update(['provider_id' => $transcriptionService->createTranscript($fileUrl)]);

        if (config('filesystems.default') === 's3') {
            Storage::disk('local')->moveToDisk('s3', $audioFilePath, $audioFilePath);
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(Throwable $exception): void
    {
        $this->subtitle->update(['status' => SubtitleStatus::ERROR]);

        SubtitleError::dispatch($this->subtitle);
    }

    private function extractAudio(VideoProcessor $videoProcessor): string
    {
        $audioFile = $videoProcessor->extractAudio($this->video->absolute_local_path);

        $this->video->update(['audio' => $audioFile]);

        return Video::AUDIO_FOLDER.DIRECTORY_SEPARATOR.$audioFile;
    }
}
