<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Config;

class Contact extends Notification implements ShouldQueue
{
    use Queueable;

    public string $name;

    public string $email;

    public string $message;

    /**
     * Create a notification instance.
     *
     * @return void
     */
    public function __construct(string $name, string $email, string $message)
    {
        $this->name = $name;
        $this->email = $email;
        $this->message = $message;
    }

    /**
     * Get the notification's channels.
     */
    public function via(AnonymousNotifiable $notifiable): array|string
    {
        return ['mail'];
    }

    /**
     * Build the mail representation of the notification.
     */
    public function toMail(AnonymousNotifiable $notifiable): MailMessage
    {
        return $this->buildMailMessage($notifiable);
    }

    /**
     * Get the contact email notification mail message.
     */
    protected function buildMailMessage(AnonymousNotifiable $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New message contact on '.Config::get('app.name').' !')
            ->from($this->email, $this->name)
            ->replyTo($this->email, $this->name)
            ->markdown('mails.contact', [
                'name' => $this->name,
                'message' => $this->message,
            ]);
    }
}
