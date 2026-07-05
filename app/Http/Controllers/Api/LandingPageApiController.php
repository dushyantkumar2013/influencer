<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LaddingPage;

class LandingPageApiController extends Controller
{
    public function publicIndex()
    {
        $pages = LaddingPage::where('status', 'Active')
            ->orderBy('created_at', 'desc')
            ->get();

        $data = [
            'success' => true,
            'data'    => $pages,
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data);
        }

        return view('landing_pages.index', $data);
    }

    public function show($slug)
    {
        $page = LaddingPage::where('slug', $slug)
            ->where('status', 'Active')
            ->firstOrFail();

        $data = [
            'success' => true,
            'data'    => $page,
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data);
        }

        return view('landing_pages.show', $data);
    }
}
