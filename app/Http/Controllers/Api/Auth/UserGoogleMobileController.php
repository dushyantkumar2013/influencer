<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Exception;

class UserGoogleMobileController extends Controller
{
    /**
     * Verify Google access token from mobile app and return Sanctum token.
     * Mobile sends the access_token obtained via expo-auth-session.
     */
    public function handleMobileToken(Request $request)
    {
        $request->validate([
            'access_token' => 'required|string',
        ]);

        try {
            // Fetch user info from Google using the access token
            $response = \Illuminate\Support\Facades\Http::get(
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

            $user = User::where('google_id', $googleUser['sub'])
                        ->orWhere('email', $googleUser['email'])
                        ->first();

            if ($user) {
                if (!$user->google_id) {
                    $user->update(['google_id' => $googleUser['sub']]);
                }
            } else {
                $user = User::create([
                    'name'      => $googleUser['name'] ?? $googleUser['email'],
                    'email'     => $googleUser['email'],
                    'google_id' => $googleUser['sub'],
                    'password'  => Hash::make(uniqid('google_', true)),
                    'status'    => 'active',
                ]);
            }

            $token = $user->createToken('user-google-mobile')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Google login successful.',
                'data'    => [
                    'token' => $token,
                    'user'  => $user,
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
