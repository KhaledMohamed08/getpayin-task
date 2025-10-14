<?php

namespace App\Services;

use App\Http\Controllers\PaymentWebhookController;
use App\Models\Hold;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class OrderService extends BaseService
{
    public function __construct()
    {
        parent::__construct(new Order());
    }

    public function create(array $data)
    {
        $order = DB::transaction(function () use ($data) {
            $hold = Hold::lockForUpdate()->findOrFail($data['hold_id']);

            if ($hold->status !== 'active' || $hold->expires_at->isPast()) {
                throw new \Exception('Invalid or expired hold');
            }

            if ($hold->order) {
                throw new \Exception('Order already exists for this hold.');
            }

            $order = $this->model->create([
                'hold_id' => $hold->id,
                'amount' => $hold->product->price * $hold->qty,
                'status' => 'pending',
            ]);

            $hold->update(['status' => 'used']);

            return $order;
        });

        $cachedWebhook = Cache::pull("pending_webhook:{$order->id}");
        if ($cachedWebhook) {
            app(PaymentWebhookController::class)->handle(
                new Request($cachedWebhook)
            );
        }

        return $order;
    }
}
