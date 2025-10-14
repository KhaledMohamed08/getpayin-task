<?php

namespace Tests\Feature;

use App\Models\Hold;
use App\Models\Order;
use App\Models\Product;
use App\Models\PaymentWebhook;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class FlashSaleFlowTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function full_flash_sale_flow_works_correctly()
    {
        $product = Product::factory()->create([
            'stock' => 10,
            'price' => 100,
        ]);

        $holdResponse = $this->postJson('/api/holds', [
            'product_id' => $product->id,
            'qty' => 3,
        ]);

        $holdResponse->assertStatus(201);
        $hold = Hold::first();
        $this->assertEquals('active', $hold->status);
        $this->assertEquals(3, $hold->qty);

        $orderResponse = $this->postJson('/api/orders', [
            'hold_id' => $hold->id,
        ]);

        $orderResponse->assertStatus(201);
        $order = Order::first();
        $this->assertEquals('pending', $order->status);

        $webhookResponse = $this->postJson('/api/payments/webhook', [
            'order_id' => $order->id,
            'status' => 'success',
            'idempotency_key' => 'pay-key-1',
        ]);

        $webhookResponse->assertStatus(200);
        $order->refresh();
        $product->refresh();

        $this->assertEquals('paid', $order->status);
        $this->assertEquals(7, $product->stock); // 10 - 3
        $this->assertEquals('used', $order->hold->status);

        $duplicateResponse = $this->postJson('/api/payments/webhook', [
            'order_id' => $order->id,
            'status' => 'success',
            'idempotency_key' => 'pay-key-1',
        ]);

        $duplicateResponse
            ->assertStatus(200)
            ->assertJson(['message' => 'Already processed']);

        $this->assertEquals(1, PaymentWebhook::count());
    }

    public function webhook_failed_should_cancel_order_and_expire_hold_without_reducing_stock()
    {
        $product = Product::factory()->create([
            'stock' => 10,
            'price' => 100,
        ]);

        $hold = Hold::factory()->create([
            'product_id' => $product->id,
            'qty' => 4,
            'status' => 'active',
            'expires_at' => now()->addMinutes(2),
        ]);

        $order = Order::factory()->create([
            'hold_id' => $hold->id,
            'amount' => $product->price * $hold->qty,
            'status' => 'pending',
        ]);

        $webhookResponse = $this->postJson('/api/payments/webhook', [
            'order_id' => $order->id,
            'status' => 'failed',
            'idempotency_key' => 'fail-key-1',
        ]);

        $webhookResponse->assertStatus(200);

        $order->refresh();
        $hold->refresh();
        $product->refresh();

        $this->assertEquals('cancelled', $order->status);
        $this->assertEquals('expired', $hold->status);
        $this->assertEquals(10, $product->stock);
    }
}
