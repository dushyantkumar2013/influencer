<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\File;

class UserApiController extends Controller
{
    public function profile(Request $request)
    {
        $data = [
            'success' => true,
            'data'    => $request->user(),
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 200);
        }

        return view('fallback', $data);
    }

    public function updateProfile(Request $request, $id)
    {
        // Security: only own profile
        if ($request->user()->id != $id) {
            $data = [
                'success' => false,
                'message' => 'Unauthorized.',
            ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 403);
        }

        return view('fallback', $data);
        }

        $request->validate([
            'name'                => 'required|string|max:255',
            'phone'               => 'nullable|string|max:20',
            'bio'                 => 'nullable|string|max:500',
            'category'            => 'nullable|string|max:100',
            'profile_photo'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'youtube_videos'      => 'nullable|integer|min:0',
            'youtube_subscribers' => 'nullable|integer|min:0',
            'youtube_views'       => 'nullable|integer|min:0',
            'x_tweets'            => 'nullable|integer|min:0',
            'x_followers'         => 'nullable|integer|min:0',
            'x_engagement'        => 'nullable|string|max:50',
            'insta_posts'         => 'nullable|integer|min:0',
            'insta_followers'     => 'nullable|integer|min:0',
            'insta_engagement'    => 'nullable|string|max:50',
            'facebook_posts'      => 'nullable|integer|min:0',
            'facebook_followers'  => 'nullable|integer|min:0',
            'facebook_engagement' => 'nullable|string|max:50',
        ]);

        $user = User::findOrFail($id);

        $user->name     = $request->name;
        $user->phone    = $request->phone;
        $user->bio      = $request->bio;
        $user->category = $request->category;

        // Profile photo upload
        if ($request->hasFile('profile_photo')) {
            $destinationPath = public_path('uploads/profile_photo');

            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }

            // Delete old photo
            if ($user->profile_photo && File::exists(public_path($user->profile_photo))) {
                File::delete(public_path($user->profile_photo));
            }

            $image     = $request->file('profile_photo');
            $file_name = 'img_' . time() . '.' . $image->getClientOriginalExtension();
            $image->move($destinationPath, $file_name);
            $user->profile_photo = 'uploads/profile_photo/' . $file_name;
        }

        // Social stats
        $user->youtube_videos      = $request->youtube_videos;
        $user->youtube_subscribers = $request->youtube_subscribers;
        $user->youtube_views       = $request->youtube_views;
        $user->x_tweets            = $request->x_tweets;
        $user->x_followers         = $request->x_followers;
        $user->x_engagement        = $request->x_engagement;
        $user->insta_posts         = $request->insta_posts;
        $user->insta_followers     = $request->insta_followers;
        $user->insta_engagement    = $request->insta_engagement;
        $user->facebook_posts      = $request->facebook_posts;
        $user->facebook_followers  = $request->facebook_followers;
        $user->facebook_engagement = $request->facebook_engagement;

        $user->save();

        $data = [
            'success' => true,
            'message' => 'Profile updated successfully.',
            'data'    => $user,
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 200);
        }

        return view('fallback', $data);
    }
}
