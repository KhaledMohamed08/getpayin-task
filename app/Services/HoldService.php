<?php

namespace App\Services;

use App\Jobs\ReleaseExpiredHoldJob;
use App\Models\Hold;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class HoldService extends BaseService
{
    public function __construct()
    {
        parent::__construct(new Hold());
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            $product = Product::lockForUpdate()->findOrFail($data['product_id']);

            if ($product->availableStock() < $data['qty']) {
                throw new \Exception('Insufficient stock available');
            }

            $hold = $this->model->create($data);

            return $hold;

        }, 3);
    }
}
