<?php

namespace App\Channels;

use App\Models\User;
use Brevo\Brevo;
use Brevo\Types\SendTransacSms;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Config;

class SmsChannel
{
    /**
     * Send the given notification.
     */
    public function send(User $notifiable, Notification $notification): void
    {
        /** @var SmsMessage $sms * */
        $sms = $notification->toSms($notifiable);

        $brevoClient = app(Brevo::class);

        $brevoClient->transactionalSms->sendTransacSms(
            new SendTransacSms([
                'recipient' => $notifiable->getPhone(),
                'sender' => Config::string('app.name'),
                'content' => $sms->getLines(),
                'type' => 'transactional',
                'tag' => ['phone_validation', 'user-'.auth()->user()->id],
                'organisationPrefix' => Config::string('app.name'),
            ]),
        );
    }
}
