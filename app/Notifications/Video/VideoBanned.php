<?php

namespace App\Notifications\Video;

use App\Models\User;
use App\Models\Video;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class VideoBanned extends Notification
{
    private Video $video;

    public function __construct(Video $video)
    {
        $this->video = $video;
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
            ->subject(__('Your video was banned'))
            ->greeting(__('Hello :name', ['name' => $notifiable->username]))
            ->lines([
                new HtmlString(
                    __('You are receiving this email because one of your videos was banned for violating our <a href=":terms_url" class="text-decoration-none">Terms of Service</a>.', [
                        'terms_url' => route('pages.terms'),
                    ])
                ),
            ])
            ->lines([
                __('Video : **:title**', ['title' => $this->video->title]),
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
            'message' => __('Your video « :title » was banned.', [
                'title' => $this->video->title,
            ]),
            'url' => route('profile.videos.index'),
            'created_at' => now(),
            'is_read' => false,
        ];
    }
}
