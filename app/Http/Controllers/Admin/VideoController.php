<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Video\DispatchVideoPublished;
use App\Enums\VideoStatus;
use App\Events\Video\VideoBanned;
use App\Models\Video;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class VideoController
{
    public function index(): View
    {
        return view('admin.videos.index', [
            'videos' => Video::filter()
                ->with([
                    'category:id,title',
                    'user' => fn ($q) => $q->withCount(['videos', 'subscribers'])->withTrashed(),
                ])
                ->withCount(['likes', 'dislikes', 'interactions', 'comments'])
                ->latest('created_at')
                ->withTrashed()
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    public function ban(Video $video): RedirectResponse
    {
        $video->update([
            'status' => VideoStatus::BANNED,
            'banned_at' => now(),
        ]);

        VideoBanned::dispatch($video);

        return redirect()->back();
    }

    public function publish(Video $video, DispatchVideoPublished $dispatchVideoPublished): RedirectResponse
    {
        $video->update([
            'status' => VideoStatus::PUBLIC,
            'published_at' => $video->uploaded_at->addMinute(),
        ]);

        $dispatchVideoPublished->execute($video);

        return redirect()->back();
    }
}
