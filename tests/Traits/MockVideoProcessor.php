<?php

namespace Tests\Traits;

use App\Models\Video;
use App\Services\VideoProcessor;
use FFMpeg\Coordinate\Dimension;
use Illuminate\Support\Facades\Storage;
use Mockery\MockInterface;

trait MockVideoProcessor
{
    protected function mockVideoProcessor(): MockInterface
    {
        return $this->mock(VideoProcessor::class, function (MockInterface $mock) {
            $mock->shouldReceive('getDuration')->andReturn(20)->byDefault();

            $mock->shouldReceive('getDimensions')->andReturn(new Dimension(1920, 1080))->byDefault();

            $mock->shouldReceive('extractImage')->andReturnUsing(function (): string {
                Storage::disk('local')->put(Video::THUMBNAIL_FOLDER.DIRECTORY_SEPARATOR.'thumbnail.jpg', 'fake image content');

                return 'thumbnail.jpg';
            })->byDefault();

            $mock->shouldReceive('convert')->andReturnArg(0)->byDefault();

            $mock->shouldReceive('hasAudio')->andReturn(true)->byDefault();

            $mock->shouldReceive('extractAudio')->andReturnUsing(function (): string {
                Storage::disk('local')->put(Video::AUDIO_FOLDER.DIRECTORY_SEPARATOR.'audio.mp3', 'fake audio content');

                return 'audio.mp3';
            })->byDefault();
        });
    }
}
