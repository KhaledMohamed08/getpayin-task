<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentWebhook extends Model
{
    protected $fillable = [
        'idempotency_key',
        'payload'
    ];

    protected $casts = [
        'payload' => 'array'
    ];
}
