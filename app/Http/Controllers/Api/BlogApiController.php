<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;

class BlogApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::where('status', 'published')
            ->orderBy('published_at', 'desc');

        if ($request->category) {
            $query->where('category', $request->category);
        }

        $blogs = $query->paginate(9);

        $data = [
            'success' => true,
            'data'    => $blogs,
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data);
        }

        return view('blogs.index', $data);
    }

    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $data = [
            'success' => true,
            'data'    => $blog,
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data);
        }

        return view('blogs.show', $data);
    }

    public function categories()
    {
        $categories = Blog::where('status', 'published')
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category');

        $data = [
            'success' => true,
            'data'    => $categories,
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data);
        }

        return view('blogs.categories', $data);
    }
}
