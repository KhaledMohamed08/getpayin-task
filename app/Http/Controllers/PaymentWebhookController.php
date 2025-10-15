<?php

namespace App\Http\Controllers;

use App\helpers\ApiResponse;
use App\Http\Requests\StorePaymentWebhookRequest;
use App\Models\PaymentWebhook;
use App\Services\OrderService;
use App\Services\PaymentWebhookService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PaymentWebhookController extends Controller
{
    public function __construct(protected PaymentWebhookService $paymentWebhookService)
    {}

    public function handle(StorePaymentWebhookRequest $request)
    {
        return $this->paymentWebhookService->handle($request->validated());
    }
}
