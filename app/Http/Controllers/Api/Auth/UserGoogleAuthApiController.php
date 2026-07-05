<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Exception;

class UserGoogleAuthApiController extends Controller
{
    /**
     * Return the Google OAuth redirect URL (frontend opens this in browser).
     */
    public function redirectUrl()
    {
        $url = Socialite::driver('google')
            ->redirectUrl(config('services.google_api.redirect'))
            ->stateless()
            ->redirect()
            ->getTargetUrl();

        return response()->json([
            'success' => true,
            'url'     => $url,
        ]);
    }

    /**
     * Handle Google callback — return Sanctum token to frontend.
     */
    public function handleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')
                ->redirectUrl(config('services.google_api.redirect'))
                ->stateless()
                ->user();

            $user = User::where('google_id', $googleUser->id)
                        ->orWhere('email', $googleUser->email)
                        ->first();

            if ($user) {
                if (!$user->google_id) {
                    $user->update(['google_id' => $googleUser->id]);
                }
            } else {
                $user = User::create([
                    'name'      => $googleUser->name,
                    'email'     => $googleUser->email,
                    'google_id' => $googleUser->id,
                    'password'  => Hash::make(uniqid('google_', true)),
                    'status'    => 'active',
                ]);
            }

            $token = $user->createToken('user-google-token')->plainTextToken;

            // Redirect to frontend with token (frontend reads from URL params)
            $frontendUrl = env('FRONTEND_URL', 'http://localhost:3000');
            return redirect("{$frontendUrl}/auth/google/callback?token={$token}&role=user");

        } catch (Exception $e) {
            $frontendUrl = env('FRONTEND_URL', 'http://localhost:3000');
            return redirect("{$frontendUrl}/login?error=google_failed");
        }
    }
}
