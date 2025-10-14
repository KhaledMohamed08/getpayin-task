<?php

namespace App\Services;

use App\Models\Hold;
use App\Models\Product;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class HoldService extends BaseService
{
    public function __construct()
    {
        parent::__construct(new Hold());
    }

    public function create(array $data)
    {
        $productId = $data['product_id'];
        $lock = Cache::lock("product_hold_{$productId}", 5);

        try {
            return $lock->block(3, function () use ($data, $productId) {
                return DB::transaction(function () use ($data, $productId) {
                    $product = Product::lockForUpdate()->findOrFail($productId);

                    if ($product->availableStock() < $data['qty']) {
                        throw new \Exception('Insufficient stock available');
                    }

                    return Hold::create($data);
                });
            });
        } catch (LockTimeoutException $e) {
            throw new \Exception('This product is currently being reserved. Please try again shortly.');
        }
    }
}
