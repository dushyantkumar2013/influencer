<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    /// App\Models\Payment.php
protected $fillable = [
    'user_id',
    'payment_id',
    'transaction_id',
    'amount',
    'currency',
    'status',
];

}