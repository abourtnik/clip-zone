<?php

declare(strict_types=1);

namespace App\Actions\Video;

use App\Enums\VideoStatus;
use App\Events\Video\VideoPublished;
use App\Models\Video;

final class DispatchVideoPublished
{
    public function execute(Video $video): void
    {
        if ($video->status === VideoStatus::PUBLIC && $video->wasChanged('published_at')) {
            VideoPublished::dispatch($video);
        }
    }
}
