<?php

namespace App\Notifications\Account;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Lang;

class DeleteAccount extends Notification implements ShouldQueue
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
            ->subject(Lang::get('Your account was deleted'))
            ->greeting(__('Hello :name', ['name' => $notifiable->username]))
            ->lines([
                __('We are sorry to see you leave, but we want to confirm that your :app account has been successfully deleted.', [
                    'app' => config('app.name'),
                ]),
                __('If you have any questions or need further assistance, please feel free to reach out.'),
                __('Thank you for your time with us.'),
            ])
            ->salutation(__('Regards :app,', ['app' => config('app.name')]));
    }
}
