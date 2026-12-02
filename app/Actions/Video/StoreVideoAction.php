<?php

declare(strict_types=1);

namespace App\Actions\Video;

use App\Actions\Thumbnail\SaveThumbnailAction;
use App\Enums\VideoStatus;
use App\Http\Requests\Video\StoreVideoRequest;
use App\Models\Playlist;
use App\Models\Video;
use Carbon\CarbonInterface;

readonly class StoreVideoAction
{
    public function __construct(
        private DispatchVideoPublished $dispatchVideoPublished,
        private SaveThumbnailAction $saveThumbnailAction
    ) {}

    public function execute(StoreVideoRequest $request, Video $video): void
    {
        $validated = $request->safe()->merge([
            'slug' => $request->string('title')->slug(),
            'scheduled_at' => $request->date('scheduled_at'),
            'published_at' => $this->determinePublishedAt($request),
        ])->toArray();

        $video->update($validated);

        $this->dispatchVideoPublished->execute($video);

        $this->syncPlaylists($video, $request->array('playlists'));

        $this->saveThumbnailAction->execute(
            $video,
            $request->file('thumbnail_file'),
            $request->string('thumbnail')->value()
        );
    }

    private function determinePublishedAt(StoreVideoRequest $request): ?CarbonInterface
    {
        return match ($request->integer('status')) {
            VideoStatus::PUBLIC->value, VideoStatus::UNLISTED->value => now(),
            default => null,
        };
    }

    private function syncPlaylists(Video $video, array $playlistIds): void
    {
        $playlists = Playlist::query()
            ->whereIn('id', $playlistIds)
            ->withMax('videos as last_position', 'playlist_has_videos.position')
            ->get();

        foreach ($playlists as $playlist) {
            $playlist->videos()->attach([
                $video->id => ['position' => is_null($playlist->last_position) ? 0 : $playlist->last_position + 1],
            ]);
        }
    }
}
