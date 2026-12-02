<?php

use App\Models\User;
use App\Models\Video;
use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('App.Models.User.{id}', function (User $user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('videos.{uuid}', function (User $user, string $uuid) {
    return Video::query()->where('uuid', $uuid)->where('user_id', $user->id)->exists();
});
