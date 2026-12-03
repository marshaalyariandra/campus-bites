<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
   protected $fillable = [
        'order_code',
        'canteen_id',
        'student_name',
        'student_id_number',
        'order_type',
        'pickup_time',
        'delivery_location',
        'payment_method',
        'total_price',
        'status',
        'notes',
    ];
    public function canteen(): BelongsTo
    {
        return $this->belongsTo(Canteen::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}