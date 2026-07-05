<?php

namespace App\Http\Controllers\Api\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BrandCampaignController extends Controller
{
    public function index(Request $request)
    {
        $vendor = Auth::guard('vendor_sanctum')->user();
        
        $campaigns = Campaign::when($vendor, function($query) use ($vendor) {
                return $query->where('vendor_id', $vendor->id);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $data = [
            'success' => true,
            'data' => $campaigns
        ];

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json($data);
        }

        return view('brand.campaigns.index', $data);
    }

    public function store(Request $request)
    {
        $vendor = Auth::guard('vendor_sanctum')->user();

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'platform' => 'nullable|string',
            'budget_type' => 'required|in:fixed,negotiable,barter',
            'budget_amount' => 'nullable|numeric|min:0',
            'requirements' => 'nullable|string',
        ]);

        $campaign = Campaign::create([
            'vendor_id' => $vendor->id,
            'title' => $request->title,
            'description' => $request->description,
            'platform' => $request->platform,
            'budget_type' => $request->budget_type,
            'budget_amount' => $request->budget_amount,
            'requirements' => $request->requirements,
            'status' => 'active'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Campaign created successfully.',
            'data' => $campaign
        ], 201);
    }

    public function show($id)
    {
        $vendor = Auth::guard('vendor_sanctum')->user();
        $campaign = Campaign::where('vendor_id', $vendor->id)->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $campaign
        ]);
    }

    public function update(Request $request, $id)
    {
        $vendor = Auth::guard('vendor_sanctum')->user();
        $campaign = Campaign::where('vendor_id', $vendor->id)->findOrFail($id);

        $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'platform' => 'nullable|string',
            'budget_type' => 'nullable|in:fixed,negotiable,barter',
            'budget_amount' => 'nullable|numeric|min:0',
            'requirements' => 'nullable|string',
            'status' => 'nullable|in:draft,active,paused,completed,cancelled'
        ]);

        $campaign->update($request->only([
            'title', 'description', 'platform', 'budget_type', 
            'budget_amount', 'requirements', 'status'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Campaign updated successfully.',
            'data' => $campaign
        ]);
    }
}
