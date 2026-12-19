<?php

namespace App\Jobs;

use App\Helpers\WebhookUrl;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Http;

class SimulateTranscriptionWebhookJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public function __construct(public string $transcriptId) {}

    public function handle(): void
    {
        Http::acceptJson()
            ->timeout(10)
            ->withHeaders([
                config('webhooks.providers.transcription.header') => config('webhooks.providers.transcription.secret'),
            ])
            ->post(WebhookUrl::for('webhook.transcription'), [
                'transcript_id' => $this->transcriptId,
                'status' => 'completed',
            ])
            ->throw();
    }
}
