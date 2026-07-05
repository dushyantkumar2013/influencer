<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vendor;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Exception;

class VendorGoogleMobileController extends Controller
{
    /**
     * Verify Google access token from mobile app and return Sanctum token for vendor.
     */
    public function handleMobileToken(Request $request)
    {
        $request->validate([
            'access_token' => 'required|string',
        ]);

        try {
            $response = Http::get(
                'https://www.googleapis.com/oauth2/v3/userinfo',
                ['access_token' => $request->access_token]
            );

            if (!$response->successful()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid Google access token.',
                ], 422);
            }

            $googleUser = $response->json();

            if (empty($googleUser['email'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Could not retrieve email from Google.',
                ], 422);
            }

            $vendor = Vendor::where('google_id', $googleUser['sub'])
                            ->orWhere('email', $googleUser['email'])
                            ->first();

            if ($vendor) {
                if (!$vendor->google_id) {
                    $vendor->update(['google_id' => $googleUser['sub']]);
                }
            } else {
                $vendor = Vendor::create([
                    'name'      => $googleUser['name'] ?? $googleUser['email'],
                    'email'     => $googleUser['email'],
                    'google_id' => $googleUser['sub'],
                    'password'  => Hash::make(uniqid('google_', true)),
                    'status'    => 'active',
                ]);
            }

            $token = $vendor->createToken('vendor-google-mobile')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Google login successful.',
                'data'    => [
                    'token'  => $token,
                    'vendor' => $vendor,
                ],
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Google authentication failed: ' . $e->getMessage(),
            ], 422);
        }
    }
}
