<?php

namespace App\Listeners;

use App\Events\Export\ExportFail;
use App\Events\Export\ExportFinished;
use App\Notifications\Export\ExportError;
use App\Notifications\Export\ExportSuccess;

class ExportEventSubscriber
{
    /**
     * Handle the event.
     */
    public function handleExportSuccess(ExportFinished $event): void
    {
        $event->user->notify(new ExportSuccess($event->export));
    }

    /**
     * Handle the event.
     */
    public function handleExportFail(ExportFail $event): void
    {
        $event->user->notify(new ExportError($event->export));
    }
}
