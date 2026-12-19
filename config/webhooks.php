<?php

return [
    'providers' => [
        'brevo' => [
            'mode' => 'bearer',
            'secret' => env('BREVO_WEBHOOK_SECRET'),
        ],
        'transcription' => [
            'mode' => 'header',
            'secret' => env('TRANSCRIPION_WEBHOOK_SECRET', 'secret'),
            'header' => 'X-Transcription-Webhook-Secret',
        ],
    ],
    'webhook_base_url' => env('WEBHOOK_BASE_URL'),
];
