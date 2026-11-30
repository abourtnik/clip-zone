<?php

namespace App\Observers;

use App\Jobs\ReindexUser;
use App\Models\Video;

class VideoUserIndexObserver
{
    public function created(Video $video): void
    {
        $this->sync($video);
    }

    public function updated(Video $video) : void
    {
        if ($video->wasChanged('status')) {
            $this->sync($video);
        }
    }

    public function deleted(Video $video) : void
    {
        $this->sync($video);
    }

    public function forceDeleted(Video $video): void
    {
        $this->sync($video);
    }

    public function restored(Video $video): void
    {
        $this->sync($video);
    }

    private function sync(Video $video): void
    {
        ReindexUser::dispatch($video->user);
    }
}
