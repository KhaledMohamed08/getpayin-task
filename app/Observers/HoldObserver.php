<?php

namespace App\Observers;

use App\Events\HoldCreated;
use App\Models\Hold;

class HoldObserver
{
    /**
     * Handle the Hold "created" event.
     */
    public function created(Hold $hold): void
    {
        HoldCreated::dispatch($hold);
    }

    /**
     * Handle the Hold "updated" event.
     */
    public function updated(Hold $hold): void
    {
        //
    }

    /**
     * Handle the Hold "deleted" event.
     */
    public function deleted(Hold $hold): void
    {
        //
    }

    /**
     * Handle the Hold "restored" event.
     */
    public function restored(Hold $hold): void
    {
        //
    }

    /**
     * Handle the Hold "force deleted" event.
     */
    public function forceDeleted(Hold $hold): void
    {
        //
    }
}
