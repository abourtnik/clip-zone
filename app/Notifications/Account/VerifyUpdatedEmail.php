<?php

namespace App\Notifications\Account;

use App\Models\User;
use Carbon\CarbonInterval;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\URL;

class VerifyUpdatedEmail extends Notification implements ShouldQueue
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
        $verificationUrl = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject(__('Updating your email address'))
            ->greeting(__('Hello :name', ['name' => $notifiable->username]))
            ->lines([
                __('An email update address has been requested for your :app account.', [
                    'app' => config('app.name'),
                ]),
                __('Please confirm your change request by clicking the following link.'),
            ])
            ->action(__('Confirm this email address'), $verificationUrl)
            ->lines([
                __('This link is available for :count hours.', [
                    'count' => CarbonInterval::minutes(config('auth.verification.expire'))->totalHours,
                ]),
                __('If you did not initiate this request, you can ignore this email.'),
            ])
            ->salutation(__('Regards :app,', ['app' => config('app.name')]));
    }

    /**
     * Get the verification URL for the given notifiable.
     */
    private function verificationUrl(User $notifiable): string
    {
        return URL::temporarySignedRoute(
            'verification.verify.update',
            Carbon::now()->addMinutes(Config::get('auth.verification.expire', 60)),
            [
                'id' => $notifiable->getKey(),
                'hash' => sha1($notifiable->getTemporaryEmailForVerification()),
            ]
        );
    }
}
