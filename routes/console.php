<?php

use App\Console\Commands\Brevo\BrevoSync;
use App\Console\Commands\DeleteExpiredChunks;
use App\Console\Commands\DeleteUnconfirmedUsers;
use App\Console\Commands\Premium\SendCardExpiration;
use App\Console\Commands\Premium\SendTrialsEnd;
use App\Console\Commands\PublishScheduledVideos;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schedule;
use Laravel\Nightwatch\Console\Sample;
use Laravel\Scout\Console\ImportCommand;

$LOG_PATH = storage_path('logs/cron.log');

// ACCOUNTS
Schedule::command(DeleteUnconfirmedUsers::class)
    ->hourly()
    ->appendOutputTo($LOG_PATH);

// Clear expired tokens
Schedule::command('sanctum:prune-expired')
    ->daily()
    ->appendOutputTo($LOG_PATH);

// Deleting Expired Password Reset Tokens
Schedule::command('auth:clear-resets')
    ->everyFifteenMinutes()
    ->appendOutputTo($LOG_PATH);

// PREMIUM
Schedule::command(SendTrialsEnd::class)
    ->dailyAt('12:00')
    ->appendOutputTo($LOG_PATH);

Schedule::command(SendCardExpiration::class)
    ->cron('30 9 1,16,28-31 * *')
    ->when(fn () => in_array(now()->day, [1, 16]) || now()->isLastOfMonth())
    ->appendOutputTo($LOG_PATH);

// VIDEOS
Schedule::command(DeleteExpiredChunks::class)
    ->dailyAt('4:00')
    ->appendOutputTo($LOG_PATH);

Schedule::command(PublishScheduledVideos::class)
    ->everyMinute()
    ->tap(Sample::rate(0.02))
    ->withoutOverlapping(10)
    ->appendOutputTo($LOG_PATH);

// Sync views_count for videos index Meilisearch
Schedule::command(ImportCommand::class, ['App\Models\Video'])
    ->dailyAt('3:00')
    ->appendOutputTo($LOG_PATH);

// Brevo Sync
Schedule::command(BrevoSync::class)
    ->when(Config::boolean('services.brevo.sync_enabled'))
    ->dailyAt('4:30')
    ->appendOutputTo($LOG_PATH);
