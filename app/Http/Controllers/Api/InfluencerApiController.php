<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class InfluencerApiController extends Controller
{
    public function index(Request $request)
    {
        $influencers = User::where('status', 'active')
            ->where(function ($q) {
                // Show if subscription is active (not expired)
                $q->whereNotNull('subscription_expires_at')
                  ->where('subscription_expires_at', '>', now());
            })
            ->paginate(12);

        $data = [
            'success' => true,
            'data'    => $influencers,
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data);
        }

        return view('influencers.index', $data);
    }

    public function categories()
    {
        $categories = User::where('status', 'active')
            ->where(function ($q) {
                $q->whereNotNull('subscription_expires_at')
                  ->where('subscription_expires_at', '>', now());
            })
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $data = [
            'success' => true,
            'data'    => $categories,
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data);
        }

        return view('influencers.categories', $data);
    }

    /**
     * Find by slug (e.g. priya-sharma-a3f2) or fallback to numeric ID
     */
    public function show($slug)
    {
        // Try slug first, then numeric ID as fallback
        $influencer = User::where('status', 'active')
            ->where('slug', $slug)
            ->first();

        if (!$influencer && is_numeric($slug)) {
            $influencer = User::where('status', 'active')->find($slug);
        }

        if (!$influencer) {
            return response()->json(['success' => false, 'message' => 'Influencer not found.'], 404);
        }

        $data = [
            'success' => true,
            'data'    => $influencer,
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data);
        }

        return view('influencers.show', $data);
    }
}
