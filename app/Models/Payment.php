<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $table = 'payments';

    protected $fillable = [
        'order_id',
        'metode_pembayaran',
        'transaction_id',
        'reference',
        'checkout_url',
        'pay_code',
        'gross_amount',
        'status_pembayaran',
        'waktu_pembayaran',
        'response_tripay'
    ];

    protected $casts = [
        'waktu_pembayaran' => 'datetime',
        'response_tripay' => 'array',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
