<?php

declare(strict_types=1);

namespace App\Actions\Video;

use App\Helpers\File;
use App\Models\Subtitle;
use App\Models\Video;

final class DeleteVideoAction
{
    public function execute(Video $video): void
    {
        if (! $this->shouldForceDelete($video)) {
            $video->delete();

            return;
        }

        File::deleteIfExist($video->file, Video::VIDEO_FOLDER);
        File::deleteIfExist($video->audio, Video::AUDIO_FOLDER);

        $this->deleteThumbnails($video);
        $this->deleteSubtitles($video);

        $video->forceDelete();
    }

    private function deleteThumbnails(Video $video): void
    {
        foreach ($video->thumbnails as $thumbnail) {
            $thumbnail->delete();
            File::deleteIfExist($thumbnail->file, Video::THUMBNAIL_FOLDER);
        }
    }

    private function deleteSubtitles(Video $video): void
    {
        foreach ($video->subtitles as $subtitle) {
            $subtitle->delete();
            File::deleteIfExist($subtitle->file, Subtitle::FILE_FOLDER);
        }
    }

    private function shouldForceDelete(Video $video): bool
    {
        return $video->user->is_admin || app()->isLocal();
    }
}
