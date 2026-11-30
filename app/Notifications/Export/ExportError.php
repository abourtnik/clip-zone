<?php

namespace App\Notifications\Export;

use App\Models\Export;
use App\Models\User;
use Illuminate\Notifications\Notification;

class ExportError extends Notification
{
    private Export $export;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(Export $export)
    {
        $this->export = $export;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(User $notifiable): array
    {
        return ['database', 'broadcast'];
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(User $notifiable): array
    {
        return [
            'message' => __('Your export was failed !'),
            'url' => route('admin.exports.index'),
            'created_at' => now(),
            'is_read' => false,
        ];
    }
}
