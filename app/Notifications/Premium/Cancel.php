<?php

namespace App\Notifications\Premium;

use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class Cancel extends Notification
{
    /**
     * Get the notification's channels.
     */
    public function via(User $notifiable): array|string
    {
        return ['mail'];
    }

    /**
     * Build the mail representation of the notification.
     */
    public function toMail(User $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('Your :app Premium subscription has been canceled.', [
                'app' => config('app.name'),
            ]))
            ->greeting(__('Hello :name', ['name' => $notifiable->username]))
            ->lines([
                __('Your **:app Premium** subscription has been canceled. We regret that you no longer wish to use this service. Please note that you will no longer benefit from the advantages of your :app Premium subscription.', [
                    'app' => config('app.name'),
                ]),
                __('If you change your mind, you can easily renew your subscription.'),
            ])
            ->action(__('Renew my subscription'), route('profile.edit'))
            ->salutation(__('Regards :app,', ['app' => config('app.name')]));
    }
}
