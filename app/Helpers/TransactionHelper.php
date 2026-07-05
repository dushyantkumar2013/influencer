<?php

use App\Models\Payment;
use Illuminate\Support\Str;

if (!function_exists('generateTransactionId')) {
    function generateTransactionId()
    {
        do {
            $transactionId = 'XYZTR'
                . now()->format('YmdHis')
                . strtoupper(Str::random(6));
        } while (Payment::where('transaction_id', $transactionId)->exists());

        return $transactionId;
    }

}


// | Part       | Meaning                      |
// | ---------- | ---------------------------- |
// | `XYZTR`    | Company + Transaction prefix |
// | `20260129` | Date                         |
// | `101048`   | Time (10:10:48)              |
// | `0`        | Extra precision / random     |
// | `ZJOT5`    | Random uniqueness code       |