<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Admin;

class AdminUserApiController extends Controller
{
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->get();

        $data = [
            'success' => true,
            'data'    => $users,
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 200);
        }

        return view('admin.users.index', $data);
    }

    public function admins()
    {
        $admins = Admin::orderBy('created_at', 'desc')->get();

        $data = [
            'success' => true,
            'data'    => $admins,
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 200);
        }

        return view('fallback', $data);
    }
}
