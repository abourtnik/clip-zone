<?php

return [
    'default' => env('TRANSCRIPTION_DRIVER', 'fake'),
    'providers' => [
        'fake' => [],
        'assemblyai' => [
            'api_key' => env('ASSEMBLYAI_API_KEY', ''),
        ],
    ],
];
