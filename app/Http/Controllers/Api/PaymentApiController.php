<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Razorpay\Api\Api;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;

class PaymentApiController extends Controller
{
    public function razorpaySuccess(Request $request)
    {
        $request->validate([
            'payment_id' => 'required|string',
        ]);

        $paymentId = $request->payment_id;

        // Prevent duplicate entry
        if (Payment::where('payment_id', $paymentId)->exists()) {
            $data = [
                'success' => true,
                'message' => 'Payment already processed.',
            ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 200);
        }

        return view('fallback', $data);
        }

        try {
            $api     = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));
            $payment = $api->payment->fetch($paymentId);

            Payment::create([
                'user_id'        => $request->user()->id,
                'payment_id'     => $paymentId,
                'transaction_id' => generateTransactionId(),
                'amount'         => $payment->amount / 100,
                'currency'       => $payment->currency,
                'status'         => $payment->status,
            ]);

            User::where('id', $request->user()->id)->update([
                'payment_at' => Carbon::createFromTimestamp($payment->created_at)
                    ->setTimezone('Asia/Kolkata')
                    ->format('Y-m-d H:i:s'),
                'payment_status' => 'paid',
            ]);

            $data = [
                'success' => true,
                'message' => 'Payment recorded successfully.',
            ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 200);
        }

        return view('fallback', $data);

        } catch (\Exception $e) {
            $data = [
                'success' => false,
                'message' => 'Payment verification failed: ' . $e->getMessage(),
            ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 422);
        }

        return view('fallback', $data);
        }
    }
}
