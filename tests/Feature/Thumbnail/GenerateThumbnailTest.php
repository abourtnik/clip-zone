<?php

declare(strict_types=1);

namespace Tests\Feature\Thumbnail;

use App\Enums\ThumbnailStatus;
use App\Events\Thumbnail\ThumbnailGenerated;
use App\Jobs\GenerateThumbnail;
use App\Models\Video;
use App\Services\VideoProcessor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use Tests\Traits\MockVideoProcessor;

class GenerateThumbnailTest extends TestCase
{
    use MockVideoProcessor, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Event::fake();

        Storage::fake('local');
    }

    #[Test]
    public function generate_thumbnail(): void
    {
        /* @var $video Video */
        $video = Video::factory()
            ->draft()
            ->withDefaultThumbnails()
            ->forUser()
            ->create();

        $thumbnail = $video->thumbnails()->first();

        $job = new GenerateThumbnail($thumbnail, 1000, true);

        /* @var $videoProcessor VideoProcessor */
        $videoProcessor = $this->mockVideoProcessor();

        $job->handle($videoProcessor);

        $thumbnail->refresh();

        $this->assertIsString($thumbnail->file);
        $this->assertTrue($thumbnail->is_active);
        $this->assertEquals(ThumbnailStatus::GENERATED, $thumbnail->status);

        Storage::disk('local')->assertCount(Video::THUMBNAIL_FOLDER, 1);

        Event::assertDispatchedOnce(ThumbnailGenerated::class);
    }
}
