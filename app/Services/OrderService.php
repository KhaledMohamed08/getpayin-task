<?php

namespace App\Services;

use App\Models\Hold;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class OrderService extends BaseService
{
    public function __construct()
    {
        parent::__construct(new Order());
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            $hold = Hold::lockForUpdate()->findOrFail($data['hold_id']);

            if ($hold->status !== 'active' || $hold->expires_at->isPast()) {
                throw new \Exception('Invalid or expired hold');
            }

            $order = $this->model->create([
                'hold_id' => $hold->id,
                'amount' => $hold->product->price * $hold->qty,
                'status' => 'pending',
            ]);

            $hold->update(['status' => 'completed']);

            return $order;
        });
    }
}
