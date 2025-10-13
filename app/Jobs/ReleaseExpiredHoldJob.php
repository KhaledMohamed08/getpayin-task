<?php

namespace App\Jobs;

use App\Services\HoldService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ReleaseExpiredHoldJob implements ShouldQueue
{
    use Queueable, Dispatchable, InteractsWithQueue, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $holdId)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $hold = app(HoldService::class)->find($this->holdId);
        if (!$hold || $hold->status !== 'active') return;

        if ($hold->expires_at->isPast()) {
            $hold->update(['status' => 'expired']);
        }
    }
}
