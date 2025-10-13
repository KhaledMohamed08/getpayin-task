<?php

namespace App\Listeners;

use App\Events\HoldCreated;
use App\Jobs\ReleaseExpiredHoldJob;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class ScheduleHoldRelease implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(HoldCreated $event): void
    {
        ReleaseExpiredHoldJob::dispatch($event->hold->id)->delay($event->hold->expires_at);
    }
}
