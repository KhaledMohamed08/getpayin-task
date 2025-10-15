<?php

namespace App\Services;

use App\helpers\ApiResponse;
use App\Models\PaymentWebhook;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PaymentWebhookService extends BaseService
{
    public function __construct()
    {
        parent::__construct(new PaymentWebhook());
    }

    public function handle($data)
    {
        if (PaymentWebhook::where('idempotency_key', $data['idempotency_key'])->exists()) {
            return ApiResponse::success(null, 'Already processed');
        }

        DB::transaction(function () use ($data) {
            $this->model->create([
                'idempotency_key' => $data['idempotency_key'],
                'payload' => $data,
            ]);

            $order = app(OrderService::class)->find($data['order_id']);

            if (!$order) {
                Cache::put(
                    "pending_webhook:{$data['order_id']}",
                    $data,
                    now()->addMinutes(5)
                );
                return;
            }

            if ($data['status'] === 'success') {
                $order->update(['status' => 'paid']);
                $product = $order->hold->product;
                $product->decrement('stock', $order->hold->qty);
            } else {
                $order->update(['status' => 'cancelled']);
                $order->hold->update(['status' => 'expired']);
            }
        });

        return ApiResponse::success(null, 'Processed');
    }
}