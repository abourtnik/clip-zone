<?php

namespace App\Notifications\Comment;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class CommentBanned extends Notification
{
    private Comment $comment;

    public function __construct(Comment $comment)
    {
        $this->comment = $comment;
    }

    /**
     * Get the notification's channels.
     */
    public function via(User $notifiable): array|string
    {
        return ['mail', 'database', 'broadcast'];
    }

    /**
     * Build the mail representation of the notification.
     */
    public function toMail(User $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('Your comment was banned'))
            ->greeting(__('Hello :name', ['name' => $notifiable->username]))
            ->lines([
                new HtmlString(
                    __('You are receiving this email because one of your comments was banned for violating our <a href=":terms_url" class="text-decoration-none">Terms of Service</a>.', [
                        'terms_url' => route('pages.terms'),
                    ])
                ),
            ])
            ->lines([
                __('Video : **:title**', ['title' => $this->comment->video->title]),
                __('Comment : **:title**', ['content' => $this->comment->content]),
                __('Date of the comment : :date', ['date' => $this->comment->created_at->translatedFormat('d F Y')]),
            ])
            ->line(__('If you want contest this decision, please contact our support.'))
            ->action(__('Contact Support'), route('contact.show'))
            ->salutation(__('Regards :app,', ['app' => config('app.name')]));
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(User $notifiable): array
    {
        return [
            'message' => __('Your comment from video « :title » was banned.', [
                'title' => $this->comment->video->title,
            ]),
            'url' => route('profile.activity.index', ['type' => 'comments']),
            'created_at' => now(),
            'is_read' => false,
        ];
    }
}
