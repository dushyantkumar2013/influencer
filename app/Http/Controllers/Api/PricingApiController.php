<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PricingApiController extends Controller
{
    public function getPlans()
    {
        $plans = \App\Models\SubscriptionPlan::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(function ($plan) {
                return [
                    'id'                => $plan->slug,
                    'name'              => $plan->name,
                    'price'             => (float) $plan->price,
                    'period'            => $plan->months . ' month' . ($plan->months > 1 ? 's' : ''),
                    'featured'          => $plan->is_popular,
                    'features'          => $plan->features ?? [],
                    'excluded_features' => [],
                    'months'            => $plan->months,
                    'currency'          => $plan->currency,
                    'db_id'             => $plan->id,
                ];
            });

        $data = [
            'success' => true,
            'data'    => $plans,
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data);
        }

        return view('pricing.plans', $data);
    }

    public function calculatePrice(Request $request)
    {
        $validated = $request->validate([
            'plan'            => 'required|string|in:starter,professional,enterprise',
            'duration'        => 'required|integer|min:1|max:12',
            'custom_features' => 'nullable|array',
        ]);

        $basePrice       = $this->getBasePrice($validated['plan']);
        $duration        = $validated['duration'];
        $durationDiscount = $this->getDurationDiscount($duration);

        $customFeaturesPrice = 0;
        if (!empty($validated['custom_features'])) {
            $customFeaturesPrice = $this->getCustomFeaturesPrice($validated['custom_features']);
        }

        $totalPrice = ($basePrice * $duration) * (1 - $durationDiscount) + $customFeaturesPrice;

        $data = [
            'success' => true,
            'data'    => [
                'base_price'           => $basePrice,
                'duration'             => $duration,
                'duration_discount'    => $durationDiscount * 100,
                'custom_features_price' => $customFeaturesPrice,
                'total_price'          => round($totalPrice, 2),
                'currency'             => 'USD',
            ],
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data);
        }

        return view('pricing.calculate', $data);
    }

    public function contactCustomPlan(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|max:255',
            'company'      => 'nullable|string|max:255',
            'phone'        => 'nullable|string|max:20',
            'budget'       => 'required|string|max:100',
            'requirements' => 'required|string|min:10',
            'timeline'     => 'nullable|string|max:100',
        ]);

        // TODO: Save to DB or send email notification

        $data = [
            'success' => true,
            'message' => 'Thank you! We will contact you within 24 hours.',
            'data'    => $validated,
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data);
        }

        return view('pricing.custom_contact', $data);
    }

    private function getBasePrice(string $plan): int
    {
        return ['starter' => 299, 'professional' => 799, 'enterprise' => 1999][$plan] ?? 299;
    }

    private function getDurationDiscount(int $duration): float
    {
        if ($duration >= 12) return 0.30;
        if ($duration >= 6)  return 0.20;
        if ($duration >= 3)  return 0.10;
        return 0;
    }

    private function getCustomFeaturesPrice(array $features): int
    {
        $prices = [
            'extra_platform'     => 50,
            'priority_support'   => 100,
            'custom_strategy'    => 200,
            'dedicated_manager'  => 500,
            'advanced_analytics' => 150,
            'content_calendar'   => 75,
            'monthly_reporting'  => 100,
        ];

        return array_sum(array_map(fn($f) => $prices[$f] ?? 0, $features));
    }
}
