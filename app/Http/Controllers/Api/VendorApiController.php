<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\States;
use App\Models\District;

class VendorApiController extends Controller
{
    public function getInfluencers()
    {
        $influencers = User::where('status', 'active')->get();

        $data = [
            'success' => true,
            'data'    => $influencers,
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 200);
        }

        return view('fallback', $data);
    }

    public function getStates()
    {
        $states = States::where('status', 'active')
            ->orderBy('name', 'ASC')
            ->get();

        $data = [
            'success' => true,
            'data'    => $states,
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 200);
        }

        return view('fallback', $data);
    }

    public function getDistricts($state_id)
    {
        $districts = District::where('states_id', $state_id)
            ->orderBy('name', 'ASC')
            ->get();

        $data = [
            'success' => true,
            'data'    => $districts,
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 200);
        }

        return view('fallback', $data);
    }
}
