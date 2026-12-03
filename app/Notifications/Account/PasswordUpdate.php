<?php

namespace App\Notifications\Account;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PasswordUpdate extends Notification implements ShouldQueue
{
    use Queueable;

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
            ->subject(__('Your password has been updated'))
            ->greeting(__('Hello :name', ['name' => $notifiable->username]))
            ->lines([
                __('You are receiving this email because your password has been updated.'),
                __('If you did not request a password update, please **immediately** contact our support.'),
            ])
            ->action(__('Contact Support'), route('contact.show'))
            ->salutation(__('Regards :app,', ['app' => config('app.name')]));
    }
}
