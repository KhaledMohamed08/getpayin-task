<?php

namespace App\Http\Controllers;

use App\helpers\ApiResponse;
use App\Models\PaymentWebhook;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PaymentWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|integer',
            'status' => 'required|in:success,failed',
            'idempotency_key' => 'required|string',
        ]);

        if (PaymentWebhook::where('idempotency_key', $validated['idempotency_key'])->exists()) {
            return ApiResponse::success(null, 'Already processed');
        }

        DB::transaction(function () use ($validated) {
            PaymentWebhook::create([
                'idempotency_key' => $validated['idempotency_key'],
                'payload' => $validated,
            ]);

            $order = app(OrderService::class)->find($validated['order_id']);

            if (!$order) {
                Cache::put(
                    "pending_webhook:{$validated['order_id']}",
                    $validated,
                    now()->addMinutes(5)
                );
                return;
            }

            if ($validated['status'] === 'success') {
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
