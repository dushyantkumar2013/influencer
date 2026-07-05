<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;

class AdminSubscriptionPlanController extends Controller
{
    public function index()
    {
        $plans = SubscriptionPlan::orderBy('sort_order')->get();
        $data = ['success' => true, 'data' => $plans];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 200);
        }

        return view('admin.subscription-plans.index', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'slug'       => 'required|string|unique:subscription_plans,slug|max:50',
            'months'     => 'required|integer|min:1|max:120',
            'price'      => 'required|numeric|min:0',
            'currency'   => 'nullable|string|max:10',
            'features'   => 'nullable|array',
            'is_popular' => 'nullable|boolean',
            'is_active'  => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
        ]);

        $plan = SubscriptionPlan::create([
            'name'       => $request->name,
            'slug'       => $request->slug,
            'months'     => $request->months,
            'price'      => $request->price,
            'currency'   => $request->currency ?? 'INR',
            'features'   => $request->features ?? [],
            'is_popular' => $request->boolean('is_popular'),
            'is_active'  => $request->boolean('is_active', true),
            'sort_order' => $request->sort_order ?? 0,
        ]);

        $data = ['success' => true, 'message' => 'Plan created.', 'data' => $plan];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 201);
        }

        return view('fallback', $data);
    }

    public function update(Request $request, $id)
    {
        $plan = SubscriptionPlan::findOrFail($id);

        $request->validate([
            'name'       => 'required|string|max:100',
            'months'     => 'required|integer|min:1|max:120',
            'price'      => 'required|numeric|min:0',
            'currency'   => 'nullable|string|max:10',
            'features'   => 'nullable|array',
            'is_popular' => 'nullable|boolean',
            'is_active'  => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
        ]);

        $plan->update([
            'name'       => $request->name,
            'months'     => $request->months,
            'price'      => $request->price,
            'currency'   => $request->currency ?? 'INR',
            'features'   => $request->features ?? $plan->features,
            'is_popular' => $request->boolean('is_popular'),
            'is_active'  => $request->boolean('is_active', true),
            'sort_order' => $request->sort_order ?? $plan->sort_order,
        ]);

        $data = ['success' => true, 'message' => 'Plan updated.', 'data' => $plan];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 200);
        }

        return view('fallback', $data);
    }

    public function destroy($id)
    {
        SubscriptionPlan::findOrFail($id)->delete();
        $data = ['success' => true, 'message' => 'Plan deleted.'];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 200);
        }

        return view('fallback', $data);
    }
}
