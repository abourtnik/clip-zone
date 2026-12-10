<?php

namespace App\Jobs;

use App\Enums\ThumbnailStatus;
use App\Events\Thumbnail\ThumbnailGenerated;
use App\Events\Thumbnail\ThumbnailGeneratedError;
use App\Models\Thumbnail;
use App\Models\Video;
use App\Services\VideoProcessor;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\Attributes\DeleteWhenMissingModels;
use Illuminate\Queue\Attributes\Timeout;
use Illuminate\Queue\Attributes\Tries;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Throwable;

#[Tries(1)]
#[Timeout(120)]
#[DeleteWhenMissingModels]
class GenerateThumbnail implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Thumbnail $thumbnail,
        public int $milliseconds,
        public bool $isActive,
    ) {
        $this->onQueue('heavy');
    }

    public function handle(VideoProcessor $videoProcessor): void
    {
        $videoPath = Storage::disk('local')->path($this->thumbnail->video->path);

        $fileName = $videoProcessor->extractImage($videoPath, $this->milliseconds);

        if (is_null($fileName)) {
            throw new \Exception('Thumbnail could not be generated');

            return;
        }

        $this->thumbnail->update([
            'file' => $fileName,
            'is_active' => $this->isActive,
            'status' => ThumbnailStatus::GENERATED,
        ]);

        if (config('filesystems.default') === 's3') {
            $this->uploadToS3($this->thumbnail);
        }

        ThumbnailGenerated::dispatch($this->thumbnail);
    }

    /**
     * Handle a job failure.
     */
    public function failed(Throwable $exception): void
    {
        $this->thumbnail->update(['status' => ThumbnailStatus::ERROR]);
        ThumbnailGeneratedError::dispatch($this->thumbnail);
    }

    private function uploadToS3(Thumbnail $thumbnail): void
    {
        $path = Video::THUMBNAIL_FOLDER.DIRECTORY_SEPARATOR.$thumbnail->file;
        Storage::disk('local')->moveToDisk('s3', $path, $path);
    }
}
