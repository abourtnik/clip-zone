<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class File
{
    public static function storeAndDelete(?UploadedFile $file, string $path, ?string $initialFile = null): ?string
    {

        if ($file && $initialFile) {
            Storage::delete($path.'/'.$initialFile);
        }

        $file?->store($path);

        return $file?->hashName() ?? $initialFile;
    }

    public static function deleteIfExist(?string $file, string $path): void
    {

        if ($file) {
            Storage::delete($path.'/'.$file);
        }
    }
}
