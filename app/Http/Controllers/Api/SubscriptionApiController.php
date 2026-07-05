<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Razorpay\Api\Api;
use App\Models\Payment;
use App\Models\User;
use App\Models\SubscriptionPlan;
use Carbon\Carbon;

class SubscriptionApiController extends Controller
{
    /**
     * Get active subscription plans from DB
     */
    public function getPlans()
    {
        $plans = SubscriptionPlan::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $data = [
            'success' => true,
            'data'    => $plans,
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data);
        }

        return view('subscription.plans', $data);
    }

    /**
     * Create Razorpay order for subscription
     */
    public function createOrder(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:subscription_plans,id',
        ]);

        $plan = SubscriptionPlan::findOrFail($request->plan_id);

        if (!$plan->is_active) {
            return response()->json(['success' => false, 'message' => 'Plan is not available.'], 422);
        }

        try {
            $api   = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));
            $order = $api->order->create([
                'amount'   => (int)($plan->price * 100),
                'currency' => $plan->currency,
                'notes'    => [
                    'plan_id' => $plan->id,
                    'user_id' => $request->user()->id,
                ],
            ]);

            $data = [
                'success' => true,
                'data'    => [
                    'order_id'     => $order->id,
                    'amount'       => (int)($plan->price * 100),
                    'currency'     => $plan->currency,
                    'plan_id'      => $plan->id,
                    'plan_slug'    => $plan->slug,
                    'razorpay_key' => config('services.razorpay.key'),
                ],
            ];

            if (request()->expectsJson() || request()->is('api/*')) {
                return response()->json($data);
            }

            return view('subscription.create_order', $data);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Could not create order: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Verify payment and activate subscription
     */
    public function verifyPayment(Request $request)
    {
        $request->validate([
            'payment_id' => 'required|string',
            'order_id'   => 'required|string',
            'plan_id'    => 'required|exists:subscription_plans,id',
        ]);

        if (Payment::where('payment_id', $request->payment_id)->exists()) {
            return response()->json(['success' => true, 'message' => 'Already processed.']);
        }

        try {
            $api     = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));
            $payment = $api->payment->fetch($request->payment_id);

            if ($payment->status !== 'captured') {
                return response()->json(['success' => false, 'message' => 'Payment not captured.'], 422);
            }

            $plan = SubscriptionPlan::findOrFail($request->plan_id);
            $user = $request->user();
            $now  = Carbon::now();

            // Extend from current expiry if still active
            $startFrom = ($user->subscription_expires_at && $user->subscription_expires_at->isFuture())
                ? $user->subscription_expires_at
                : $now;

            $expiresAt = $startFrom->copy()->addMonths($plan->months);

            Payment::create([
                'user_id'        => $user->id,
                'payment_id'     => $request->payment_id,
                'transaction_id' => generateTransactionId(),
                'amount'         => $payment->amount / 100,
                'currency'       => $payment->currency,
                'status'         => $payment->status,
            ]);

            $user->update([
                'payment_status'          => 'paid',
                'payment_at'              => $now,
                'subscription_plan'       => $plan->slug,
                'subscription_expires_at' => $expiresAt,
                'status'                  => 'active',
            ]);

            $data = [
                'success' => true,
                'message' => 'Subscription activated!',
                'data'    => [
                    'plan'       => $plan->slug,
                    'expires_at' => $expiresAt->toDateTimeString(),
                    'user'       => $user->fresh(),
                ],
            ];

            if (request()->expectsJson() || request()->is('api/*')) {
                return response()->json($data);
            }

            return view('subscription.verify_payment', $data);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Payment verification failed: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Check subscription status
     */
    public function status(Request $request)
    {
        $user = $request->user();
        $data = [
            'success' => true,
            'data'    => [
                'payment_status'          => $user->payment_status,
                'subscription_plan'       => $user->subscription_plan,
                'subscription_expires_at' => $user->subscription_expires_at,
                'is_active'               => $user->isSubscriptionActive(),
                'is_expired'              => $user->isSubscriptionExpired(),
            ],
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data);
        }

        return view('subscription.status', $data);
    }
}
