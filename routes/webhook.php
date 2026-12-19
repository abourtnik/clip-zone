<?php

use App\Http\Controllers\Webhooks\BrevoWebhookController;
use App\Http\Controllers\Webhooks\StripeWebhookController;
use App\Http\Controllers\Webhooks\TranscriptionWebhookController;
use App\Http\Middleware\VerifyWebhookSignature;
use Laravel\Cashier\Http\Middleware\VerifyWebhookSignature as StripeVerifyWebhookSignature;

Route::middleware(['throttle:60,1'])
    ->prefix('webhook')
    ->name('webhook.')
    ->group(function () {
        Route::post('stripe', [StripeWebhookController::class, 'index'])
            ->middleware(StripeVerifyWebhookSignature::class)
            ->name('stripe');
        Route::post('transcription', [TranscriptionWebhookController::class, 'index'])
            ->middleware(VerifyWebhookSignature::using('transcription'))
            ->name('transcription');
        Route::post('brevo', [BrevoWebhookController::class, 'index'])
            ->middleware(VerifyWebhookSignature::using('brevo'))
            ->name('brevo');
    });
