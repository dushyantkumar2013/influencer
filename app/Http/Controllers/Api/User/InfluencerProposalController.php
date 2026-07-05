<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InfluencerProposalController extends Controller
{
    public function index()
    {
        $user = Auth::guard('sanctum')->user();
        
        $proposals = Proposal::with('campaign:id,title,budget_amount,budget_type')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $proposals
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::guard('sanctum')->user();

        $request->validate([
            'campaign_id' => 'required|exists:campaigns,id',
            'cover_letter' => 'required|string',
            'proposed_rate' => 'required|numeric|min:0',
        ]);

        // Check if already applied
        if (Proposal::where('campaign_id', $request->campaign_id)->where('user_id', $user->id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'You have already applied to this campaign.'
            ], 400);
        }

        $proposal = Proposal::create([
            'campaign_id' => $request->campaign_id,
            'user_id' => $user->id,
            'cover_letter' => $request->cover_letter,
            'proposed_rate' => $request->proposed_rate,
            'status' => 'pending'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Proposal submitted successfully.',
            'data' => $proposal
        ], 201);
    }
}
