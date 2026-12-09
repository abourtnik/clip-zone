<?php

namespace App\Policies;

use App\Models\Subtitle;
use App\Models\User;
use App\Models\Video;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class SubtitlePolicy
{
    use HandlesAuthorization;

    public const array ADMIN_ABILITIES = ['viewAny'];

    public function before(?User $user, string $ability): ?bool
    {
        if (in_array($ability, self::ADMIN_ABILITIES) && $user?->is_admin) {
            return true;
        }

        return null;
    }

    /**
     * Determine whether the user can view any subtitles.
     */
    public function viewAny(User $user, Video $video): Response|bool
    {
        return $video->user()->is($user)
            ? Response::allow()
            : Response::denyWithStatus(403);
    }

    /**
     * Determine whether the user can create the subtitles.
     */
    public function create(User $user, Video $video): Response|bool
    {
        return !$video->is_failed && !$video->is_banned && $video->user()->is($user)
            ? Response::allow()
            : Response::denyWithStatus(403);
    }

    public function show(?User $user, Subtitle $subtitle): Response|bool
    {
        return $subtitle->is_public || $subtitle->video->user->is($user)
            ? Response::allow()
            : Response::denyWithStatus(403);
    }

    /**
     * Determine whether the user can update the subtitle.
     */
    public function update(User $user, Subtitle $subtitle): Response|bool
    {
        return $subtitle->video->user->is($user) && !$subtitle->video->is_banned && !$subtitle->video->is_failed && $subtitle->is_uploaded
            ? Response::allow()
            : Response::denyWithStatus(403);
    }

    /**
     * Determine whether the user can toggle the subtitle.
     */
    public function toggle(User $user, Subtitle $subtitle): Response|bool
    {
        return $subtitle->video->user->is($user) && !$subtitle->video->is_banned && $subtitle->can_be_enabled
            ? Response::allow()
            : Response::denyWithStatus(403);
    }

    /**
     * Determine whether the user can delete the subtitle.
     */
    public function delete(User $user, Subtitle $subtitle): Response|bool
    {
        return $subtitle->video->user->is($user) && !$subtitle->video->is_banned && $subtitle->is_uploaded
            ? Response::allow()
            : Response::denyWithStatus(404);
    }
}
