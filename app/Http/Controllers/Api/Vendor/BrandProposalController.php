<?php

namespace App\Http\Controllers\Api\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BrandProposalController extends Controller
{
    public function index(Request $request)
    {
        $vendor = Auth::guard('vendor_sanctum')->user();
        
        // Fetch proposals for campaigns owned by this vendor
        $campaignIds = Campaign::where('vendor_id', $vendor->id)->pluck('id');
        
        $query = Proposal::with('user:id,name,profile_photo,category')
            ->whereIn('campaign_id', $campaignIds);
            
        if ($request->has('campaign_id')) {
            $query->where('campaign_id', $request->campaign_id);
        }

        $proposals = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $proposals
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $vendor = Auth::guard('vendor_sanctum')->user();
        
        $request->validate([
            'status' => 'required|in:accepted,rejected'
        ]);

        $proposal = Proposal::whereHas('campaign', function($q) use ($vendor) {
            $q->where('vendor_id', $vendor->id);
        })->findOrFail($id);

        $proposal->status = $request->status;
        $proposal->save();

        return response()->json([
            'success' => true,
            'message' => 'Proposal status updated successfully.',
            'data' => $proposal
        ]);
    }
}
