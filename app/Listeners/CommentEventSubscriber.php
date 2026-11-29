<?php

namespace App\Listeners;

use App\Events\Comment\CommentBanned;
use App\Events\Comment\CommentPosted;
use App\Notifications\Activity\NewComment;
use App\Notifications\Comment\CommentBanned as CommentBannedNotification;

class CommentEventSubscriber
{
    /**
     * Handle comment banned events.
     */
    public function handleCommentBanned(CommentBanned $event): void
    {
        $event->comment->user->notify(new CommentBannedNotification($event->comment));
    }

    public function handleCommentPosted(CommentPosted $event): void
    {
        $comment = $event->comment->loadMissing('user', 'video.user');
        $owner = $comment->video->user;

        if ($comment->user->isNot($owner)) {
            $owner->notify(new NewComment($comment));
        }
    }
}
