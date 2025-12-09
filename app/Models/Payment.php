<?php

namespace App\Models;

class Payment extends BaseModel
{
    protected $collection = 'payments';
    protected $fillable = ['household_id', 'amount', 'payment_date', 'status'];
    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'datetime',
        'status' => 'string', // pending, paid, failed
    ];
}
