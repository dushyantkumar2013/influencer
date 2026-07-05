<?php

namespace App\Http\Controllers\Api\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Proposal;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BrandContractController extends Controller
{
    /**
     * Accept a proposal, create a contract, and "fund" the escrow
     */
    public function createContract(Request $request)
    {
        $vendor = Auth::guard('vendor_sanctum')->user();

        $request->validate([
            'proposal_id' => 'required|exists:proposals,id',
        ]);

        $proposal = Proposal::with('campaign')->findOrFail($request->proposal_id);

        if ($proposal->campaign->vendor_id !== $vendor->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        DB::beginTransaction();
        try {
            // Update proposal status
            $proposal->status = 'accepted';
            $proposal->save();

            // Create contract
            $contract = Contract::create([
                'proposal_id' => $proposal->id,
                'vendor_id' => $vendor->id,
                'user_id' => $proposal->user_id,
                'amount' => $proposal->proposed_rate,
                'status' => 'funded', // Funds are in escrow
            ]);

            // Add funds to Influencer's pending balance (Escrow)
            $wallet = Wallet::firstOrCreate(['user_id' => $proposal->user_id]);
            $wallet->pending_balance += $contract->amount;
            $wallet->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Contract created and funded in escrow successfully.',
                'data' => $contract
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Approve the submitted work and release funds from Escrow to Available Balance
     */
    public function releaseFunds(Request $request, $contractId)
    {
        $vendor = Auth::guard('vendor_sanctum')->user();
        $contract = Contract::where('vendor_id', $vendor->id)->findOrFail($contractId);

        if ($contract->status !== 'funded' && $contract->status !== 'submitted') {
            return response()->json(['success' => false, 'message' => 'Contract must be in funded or submitted state.'], 400);
        }

        DB::beginTransaction();
        try {
            $contract->status = 'approved';
            $contract->save();

            // Release funds from pending to available
            $wallet = Wallet::firstOrCreate(['user_id' => $contract->user_id]);
            $wallet->pending_balance -= $contract->amount;
            $wallet->balance += $contract->amount;
            $wallet->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Funds released to influencer successfully.',
                'data' => $contract
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
