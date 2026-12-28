<?php

namespace App\Notifications\Premium;

use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class CardExpired extends Notification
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
            ->subject(__('Your credit card is about to expire'))
            ->greeting(__('Hello :name', ['name' => $notifiable->username]))
            ->lines([
                __('This is a friendly reminder that your card ending in :last4 expires in **:days days**.', [
                    'last4' => $notifiable->premium_subscription->card_last4,
                    'days' => (int) ceil(now()->diffInDays($notifiable->premium_subscription->card_expired_at)),
                ]),
                __('To keep your Premium access and avoid any interruption of your services, please enter your new card details by clicking the button above.'),
            ])
            ->action(__('Update my card'), $notifiable->billingPortalUrl(route('profile.edit')))
            ->line(
                new HtmlString(
                    __('Need help ? Contact our <a href=":support_url" class="text-decoration-none">Support</a>.', [
                        'support_url' => route('contact.show'),
                    ])
                ),
            )
            ->salutation(__('Regards :app,', ['app' => config('app.name')]));
    }
}
