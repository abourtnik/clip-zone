<?php

namespace App\Actions\Video;

use App\Actions\Thumbnail\SaveThumbnailAction;
use App\Enums\VideoStatus;
use App\Http\Requests\Video\UpdateVideoRequest;
use App\Models\Playlist;
use App\Models\Video;
use Carbon\CarbonInterface;

readonly class UpdateVideoAction
{
    public function __construct(
        private DispatchVideoPublished $dispatchVideoPublished,
        private SaveThumbnailAction $saveThumbnailAction
    ) {}

    public function execute(UpdateVideoRequest $request, Video $video): void
    {
        $validated = $request->safe()->merge([
            'slug' => $request->string('title')->slug(),
            'scheduled_at' => $this->determineScheduledAt($request),
            'published_at' => $this->determinePublishedAt($request, $video),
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

    private function determineScheduledAt(UpdateVideoRequest $request): ?string
    {
        return match ($request->integer('status')) {
            VideoStatus::SCHEDULED->value => $request->date('scheduled_at'),
            default => null,
        };
    }

    private function determinePublishedAt(UpdateVideoRequest $request, Video $video): ?CarbonInterface
    {
        // Published date is the first date that video become public, this data never be updated after first publication

        if ($video->published_at) {
            return $video->published_at;
        }

        return match ($request->integer('status')) {
            VideoStatus::PUBLIC->value, VideoStatus::UNLISTED->value => now(),
            default => null,
        };
    }

    private function syncPlaylists(Video $video, array $playlistIds): void
    {
        $dataToSync = [];

        $playlists = Playlist::query()
            ->whereIn('id', $playlistIds)
            ->withMax('videos as last_position', 'playlist_has_videos.position')
            ->get();

        foreach ($playlistIds as $playlist_id) {
            $playlist = $playlists->where('id', $playlist_id)->first();

            if (!$playlist) {
                continue;
            }

            $playlistVideo = $playlist->videos()->where('video_id', $video->id)->first();

            if ($playlistVideo) {
                $dataToSync[$playlist_id] = ['position' => $playlistVideo->pivot->position];

                continue;
            }

            $dataToSync[$playlist_id] = ['position' => is_null($playlist->last_position) ? 0 : $playlist->last_position + 1];
        }

        $video->playlists()->sync($dataToSync);
    }
}
