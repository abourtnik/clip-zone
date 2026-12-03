<?php

namespace App\Notifications\Account;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class BanAccount extends Notification implements ShouldQueue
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
            ->subject(__('Your account was suspended'))
            ->greeting(__('Hello :name', ['name' => $notifiable->username]))
            ->lines([
                new HtmlString(
                    __('You are receiving this email because your account has been suspended for violating our <a href=":terms_url" class="text-decoration-none">Terms of Service</a>.', [
                        'terms_url' => route('pages.terms'),
                    ])
                ),
                __('If you want contest this decision, please contact our support.'),
            ])
            ->action(__('Contact Support'), route('contact.show'))
            ->salutation(__('Regards :app,', ['app' => config('app.name')]));
    }
}
