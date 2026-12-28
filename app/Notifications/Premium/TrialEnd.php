<?php

namespace App\Notifications\Premium;

use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TrialEnd extends Notification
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
            ->subject(__('Your :app Premium free trial ends soon.', [
                'app' => config('app.name'),
            ]))
            ->greeting(__('Hello :name', ['name' => $notifiable->username]))
            ->lines([
                __('Your free trial with :app started on :date, ending in **:days days**.', [
                    'app' => config('app.name'),
                    'date' => $notifiable->premium_subscription->created_at->isoFormat('LL'),
                    'days' => (int) ceil(now()->diffInDays($notifiable->premium_subscription->trial_ends_at)),
                ]),
                __('Your default payment method will be charged **:price every :period**, unless you cancel.', [
                    'price' => $notifiable->premium_subscription->plan->price,
                    'period' => $notifiable->premium_subscription->plan->period,
                ]),
                __('If you would like to cancel your subscription, please click on the followed link.'),
            ])
            ->action(__('Manage your subscription'), route('profile.edit'))
            ->salutation(__('Regards :app,', ['app' => config('app.name')]));
    }
}
