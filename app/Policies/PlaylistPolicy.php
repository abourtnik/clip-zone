<?php

namespace App\Policies;

use App\Models\Playlist;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class PlaylistPolicy
{
    use HandlesAuthorization;

    public const array ADMIN_ABILITIES = ['show'];

    public function before(?User $user, string $ability): ?bool
    {
        if (in_array($ability, self::ADMIN_ABILITIES) && $user?->is_admin) {
            return true;
        }

        return null;
    }

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): Response|bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Playlist $playlist): Response|bool
    {
        return true;
    }

    /**
     * Determine whether the user can view Playlist.
     */
    public function show(?User $user, Playlist $playlist): Response|bool
    {
        return $playlist->is_active || $playlist->user()->is($user)
            ? Response::allow()
            : Response::denyWithStatus(404, 'This playlist is private');
    }

    /**
     * Determine whether the user can create the model.
     */
    public function create(User $user): Response|bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Playlist $playlist): Response|bool
    {
        return $playlist->is_deletable && $playlist->user->is($user)
            ? Response::allow()
            : Response::denyWithStatus(403);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Playlist $playlist): Response|bool
    {
        return $playlist->is_deletable && $playlist->user->is($user)
            ? Response::allow()
            : Response::denyWithStatus(403);
    }

    /**
     * Determine whether the user can favorite the playlist.
     */
    public function favorite(User $user, Playlist $playlist): Response|bool
    {
        return ($playlist->is_active || $playlist->user()->is($user)) && $playlist->is_deletable
            ? Response::allow()
            : Response::denyWithStatus(404, 'This playlist is private');
    }
}
