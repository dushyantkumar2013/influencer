<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\Vendor;
use Illuminate\Support\Facades\Hash;
use Exception;

class VendorGoogleAuthApiController extends Controller
{
    /**
     * Return the Google OAuth redirect URL for brands.
     */
    public function redirectUrl()
    {
        $url = Socialite::driver('google')
            ->redirectUrl(config('services.google_brand_api.redirect'))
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
                ->redirectUrl(config('services.google_brand_api.redirect'))
                ->stateless()
                ->user();

            $vendor = Vendor::where('google_id', $googleUser->id)
                            ->orWhere('email', $googleUser->email)
                            ->first();

            if ($vendor) {
                if (!$vendor->google_id) {
                    $vendor->update(['google_id' => $googleUser->id]);
                }
            } else {
                $vendor = Vendor::create([
                    'name'      => $googleUser->name,
                    'email'     => $googleUser->email,
                    'google_id' => $googleUser->id,
                    'password'  => Hash::make(uniqid('google_', true)),
                    'status'    => 'active',
                ]);
            }

            $token = $vendor->createToken('vendor-google-token')->plainTextToken;

            // Redirect to frontend with token
            $frontendUrl = env('FRONTEND_URL', 'http://localhost:3000');
            return redirect("{$frontendUrl}/auth/google/callback?token={$token}&role=vendor");

        } catch (Exception $e) {
            $frontendUrl = env('FRONTEND_URL', 'http://localhost:3000');
            return redirect("{$frontendUrl}/brand/login?error=google_failed");
        }
    }
}
