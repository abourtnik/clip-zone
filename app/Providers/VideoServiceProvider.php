<?php

declare(strict_types=1);

namespace App\Providers;

use App\Actions\Video\ProcessUploadedVideo;
use App\Services\VideoProcessor;
use FFMpeg\FFMpeg;
use FFMpeg\FFProbe;
use Illuminate\Contracts\Support\DeferrableProvider;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;

class VideoServiceProvider extends ServiceProvider implements DeferrableProvider
{
    public function register(): void
    {
        $this->app->singleton(FFMpeg::class, fn () => FFMpeg::create([
            'ffmpeg.binaries' => config('ffmpeg.ffmpeg_binary'),
            'ffprobe.binaries' => config('ffmpeg.ffprobe_binary'),
            'timeout' => config('ffmpeg.timeout'),
            'ffmpeg.threads' => config('ffmpeg.threads'),
        ]));

        $this->app->singleton(FFProbe::class, fn () => FFProbe::create([
            'ffprobe.binaries' => config('ffmpeg.ffprobe_binary'),
        ]));

        $this->app->singleton(VideoProcessor::class);

        $this->app->when([VideoProcessor::class, ProcessUploadedVideo::class])
            ->needs(FilesystemAdapter::class)
            ->give(fn () => Storage::disk('local'));
    }

    /**
     * @return array<int, class-string>
     */
    public function provides(): array
    {
        return [
            FFMpeg::class,
            FFProbe::class,
            VideoProcessor::class,
            ProcessUploadedVideo::class,
        ];
    }
}
