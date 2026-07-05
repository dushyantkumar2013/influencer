<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use Illuminate\Http\Request;

class InfluencerCampaignController extends Controller
{
    public function index(Request $request)
    {
        $query = Campaign::with('vendor:id,company_name,name,profile_photo')
            ->where('status', 'active');

        // Optional filtering by platform
        if ($request->has('platform')) {
            $query->where('platform', $request->platform);
        }

        // Search by title or description
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $campaigns = $query->orderBy('created_at', 'desc')->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $campaigns
        ]);
    }

    public function show($id)
    {
        $campaign = Campaign::with('vendor:id,company_name,name,profile_photo')
            ->where('status', 'active')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $campaign
        ]);
    }
}
