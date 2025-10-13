<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    public function holds()
    {
        return $this->hasMany(Hold::class);
    }

    public function availableStock()
    {
        $activeHolds = $this->holds()
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->sum('qty');

        return $this->stock - $activeHolds;
    }
}
