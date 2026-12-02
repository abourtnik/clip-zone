<?php

namespace App\Actions\Thumbnail;

use App\Enums\ThumbnailStatus;
use App\Helpers\File;
use App\Models\Video;
use Illuminate\Http\UploadedFile;

class SaveThumbnailAction
{
    public const string UPLOADED = '0';

    public function execute(Video $video, ?UploadedFile $file, ?string $selected): void
    {
        if ($file) {
            $path = File::storeAndDelete($file, Video::THUMBNAIL_FOLDER, $video->uploadedThumbnail?->file);

            $video->thumbnails()->updateOrCreate(
                ['status' => ThumbnailStatus::UPLOADED],
                ['file' => $path]
            );
        }

        if ($selected === null || $selected === '') {
            return;
        }

        $selectedThumbnail = $selected === self::UPLOADED
            ? $video->thumbnails()->where('status', ThumbnailStatus::UPLOADED)->first()
            : $video->thumbnails()->whereKey($selected)->first();

        if ($selectedThumbnail === null || $selectedThumbnail->is_active) {
            return;
        }

        $video->thumbnails()->where('is_active', true)->update(['is_active' => false]);

        $selectedThumbnail->update(['is_active' => true]);
    }
}
