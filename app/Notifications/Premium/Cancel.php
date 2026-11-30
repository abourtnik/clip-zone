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
        return $this->buildMailMessage($notifiable);
    }

    /**
     * Get the reset email notification mail message for the given URL.
     */
    protected function buildMailMessage(User $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('Your :app Premium subscription has been canceled.', [
                'app' => config('app.name'),
            ]))
            ->markdown('mails.premium.cancel', [
                'notifiable' => $notifiable,
            ]);
    }
}
