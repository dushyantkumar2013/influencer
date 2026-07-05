<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InfluencerContractController extends Controller
{
    /**
     * Get all contracts for the influencer
     */
    public function index()
    {
        $user = Auth::guard('sanctum')->user();

        $contracts = Contract::with('vendor:id,company_name,name', 'proposal.campaign:id,title')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $contracts
        ]);
    }

    /**
     * Get wallet balance
     */
    public function getWallet()
    {
        $user = Auth::guard('sanctum')->user();
        $wallet = Wallet::firstOrCreate(['user_id' => $user->id]);

        return response()->json([
            'success' => true,
            'data' => $wallet
        ]);
    }
}
