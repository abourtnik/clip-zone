<?php

declare(strict_types=1);

namespace Tests\Feature\Subtitle;

use App\Enums\SubtitleStatus;
use App\Events\Subtitles\SubtitleGenerated;
use App\Integrations\Transcription\TranscriptionContract;
use App\Jobs\GenerateSubtitle;
use App\Jobs\ProcessTranscript;
use App\Jobs\SimulateTranscriptionWebhookJob;
use App\Models\Subtitle;
use App\Models\Video;
use App\Services\VideoProcessor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use Tests\Traits\MockVideoProcessor;

class GenerateSubtitleTest extends TestCase
{
    use MockVideoProcessor, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        Queue::fake([
            SimulateTranscriptionWebhookJob::class,
            ProcessTranscript::class,
        ]);

        Event::fake();
    }

    #[Test]
    public function generate_subtitle(): void
    {
        /* @var $video Video */
        $video = Video::factory()
            ->draft()
            ->withDefaultSubtitle()
            ->forUser()
            ->create();

        $subtitle = $video->subtitles()->first();

        /* @var $videoProcessor VideoProcessor */
        $videoProcessor = $this->mockVideoProcessor();

        $transcription = app(TranscriptionContract::class);

        $job = new GenerateSubtitle($video, $subtitle);

        $job->handle($transcription, $videoProcessor);

        $video->refresh();
        $subtitle->refresh();

        Queue::assertPushedOnce(SimulateTranscriptionWebhookJob::class);

        $this->assertIsString($video->audio);
        $this->assertIsString($subtitle->provider_id);

        Storage::disk('local')->assertCount(Video::AUDIO_FOLDER, 1);
    }

    #[Test]
    public function webhook(): void
    {
        Subtitle::factory()->pending()->for(Video::factory()->forUser())->create([
            'provider_id' => 'fake_123',
        ]);

        $this
            ->withHeaders([
                config('webhooks.providers.transcription.header') => config('webhooks.providers.transcription.secret'),
            ])
            ->postJson(route('webhook.transcription'), [
                'transcript_id' => 'fake_123',
                'status' => 'completed',
            ])
            ->assertNoContent();

        Queue::assertPushedOnce(ProcessTranscript::class);
    }

    #[Test]
    public function process(): void
    {
        $subtitle = Subtitle::factory()->pending()->for(Video::factory()->forUser())->create([
            'provider_id' => 'fake_123',
        ]);

        $process = new ProcessTranscript($subtitle->id);

        $transcription = app(TranscriptionContract::class);

        $process->handle($transcription);

        $subtitle->refresh();

        $this->assertEquals($subtitle->status, SubtitleStatus::GENERATED);
        $this->assertIsString($subtitle->language);
        $this->assertIsString($subtitle->file);

        Storage::disk('local')->assertCount(Subtitle::FILE_FOLDER, 1);

        Event::assertDispatchedOnce(SubtitleGenerated::class);
    }
}
