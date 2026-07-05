<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use Illuminate\Http\Request;

class AdminCampaignApiController extends Controller
{
    public function index(Request $request)
    {
        // Admin sees all campaigns across the platform
        $campaigns = Campaign::with('vendor:id,company_name,name')->orderBy('created_at', 'desc')->get();

        $data = [
            'success' => true,
            'data' => $campaigns
        ];

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json($data);
        }

        return view('brand.campaigns.index', $data);
    }
}
