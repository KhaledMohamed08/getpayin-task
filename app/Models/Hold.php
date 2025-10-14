<?php

namespace App\Models;

use App\Observers\HoldObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy(HoldObserver::class)]
class Hold extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'product_id',
        'qty',
        'expires_at',
        'status',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];


    public static function boot()
    {
        parent::boot();

        static::creating(function ($hold) {
            if (empty($hold->expires_at)) {
                $hold->expires_at = now()->addMinutes(2); // Default hold duration 2 minutes
            }
        });
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
