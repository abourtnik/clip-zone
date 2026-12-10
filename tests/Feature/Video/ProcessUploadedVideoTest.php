<?php

declare(strict_types=1);

namespace Tests\Feature\Video;

use App\Actions\Video\ProcessUploadedVideo;
use App\Events\Subtitles\SubtitleError;
use App\Integrations\Transcription\TranscriptionContract;
use App\Jobs\GenerateSubtitle;
use App\Jobs\GenerateThumbnail;
use App\Models\Video;
use Illuminate\Bus\PendingBatch;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Mockery\MockInterface;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use Tests\Traits\MockVideoProcessor;

class ProcessUploadedVideoTest extends TestCase
{
    use MockVideoProcessor, RefreshDatabase;

    private FilesystemAdapter $disk;

    private Video $video;

    private string $folder = '1/1796826081348';

    private MockInterface $processor;

    private MockInterface $transcription;

    private ProcessUploadedVideo $action;

    protected function setUp(): void
    {
        parent::setUp();

        $this->disk = Storage::fake('local');

        Bus::fake();

        $chunkPath = Video::CHUNK_FOLDER.DIRECTORY_SEPARATOR.$this->folder;

        $this->disk->makeDirectory($chunkPath);
        $this->disk->makeDirectory(Video::VIDEO_FOLDER);

        for ($i = 1; $i <= 5; $i++) {
            $this->disk->put($chunkPath.'/'.$i.'.part', 'chunk'.$i);
        }

        $this->video = Video::factory()
            ->draft()
            ->withDefaultThumbnails()
            ->withDefaultSubtitle()
            ->forUser()
            ->create();

        $this->processor = $this->mockVideoProcessor();
        $transcription = app(TranscriptionContract::class);

        $this->action = new ProcessUploadedVideo($this->processor, $this->disk, $transcription);
    }

    #[Test]
    public function upload_file(): void
    {
        $this->action->execute($this->video, $this->folder, 'mp4');

        $this->disk->assertCount(Video::VIDEO_FOLDER, 1);

        $this->video->fresh();

        $this->assertIsString($this->video->path);
        $this->assertIsInt($this->video->getRawOriginal('duration'));
        $this->assertNotNull($this->video->original_mimetype);
        $this->assertIsInt($this->video->size);
        $this->assertIsBool($this->video->is_short);
        $this->assertNotNull($this->video->is_short);

        Bus::assertBatched(function (PendingBatch $batch) {
            return $batch->jobs->count() === 4 && $batch->hasJobs([
                fn (GenerateThumbnail $job) => $job->isActive === true,
                fn (GenerateThumbnail $job) => $job->isActive === false,
                fn (GenerateThumbnail $job) => $job->isActive === false,
                fn (GenerateSubtitle $job) => $job->video->is($this->video),
            ]);
        });
    }

    #[Test]
    public function upload_video_without_audio(): void
    {
        Event::fake();

        $this->processor->shouldReceive('hasAudio')->andReturn(false);
        $this->processor->shouldNotReceive('extractAudio');

        $this->action->execute($this->video, $this->folder, 'mp4');

        Bus::assertBatched(function (PendingBatch $batch) {
            return $batch->jobs->count() === 3;
        });

        Event::assertDispatchedOnce(SubtitleError::class);
    }
}
