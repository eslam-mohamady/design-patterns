<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = [
        'event_id', 'customer_email', 'quantity', 'subtotal_cents', 'discount_cents',
        'total_cents', 'payment_method', 'coupon', 'status', 'payment_reference',
    ];

    public function event(): BelongsTo { return $this->belongsTo(Event::class); }
}
