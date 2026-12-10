<?php

namespace App\Jobs;

use App\Actions\Video\ProcessUploadedVideo;
use App\Enums\VideoStatus;
use App\Events\Video\VideoError;
use App\Models\Video;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\Attributes\Timeout;
use Illuminate\Queue\Attributes\Tries;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

#[Tries(1)]
#[Timeout(300)] // 5mn
class ProcessVideo implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public string $folder,
        public Video $video,
        public string $extension,
    ) {
        $this->onQueue('heavy');
    }

    public function handle(ProcessUploadedVideo $processUploadedVideo): void
    {
        $processUploadedVideo->execute($this->video, $this->folder, $this->extension);
    }

    public function failed(Throwable $exception): void
    {
        $this->video->update(['status' => VideoStatus::FAILED]);
        VideoError::dispatch($this->video);
    }
}
