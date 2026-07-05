<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaddingPage;
use Illuminate\Support\Str;

class AdminLandingPageApiController extends Controller
{
    public function index()
    {
        $pages = LaddingPage::orderBy('created_at', 'desc')->get();

        $data = [
            'success' => true,
            'data'    => $pages,
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 200);
        }

        return view('admin.landing-pages.index', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'            => 'required|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'meta_keywords'    => 'nullable|string|max:255',
            'tags'             => 'nullable|string',
            'description'      => 'nullable|string',
            'status'           => 'required|in:Active,Inactive',
            'robots'           => 'required|in:index,noindex',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $model = new LaddingPage();
        $model->title            = $request->title;
        $model->slug             = Str::slug($request->title);
        $model->meta_keywords    = $request->meta_keywords;
        $model->meta_description = $request->meta_description;
        $model->tags             = $request->tags;
        $model->description      = $request->description;
        $model->status           = $request->status;
        $model->robots           = $request->robots;

        if ($request->hasFile('image')) {
            $path = public_path('uploads/ladding-pages');
            if (!file_exists($path)) mkdir($path, 0777, true);

            $image      = $request->file('image');
            $cleanTitle = strtolower(preg_replace('/\s+/', '-', preg_replace('/[^a-zA-Z0-9\s]/', '', $request->title)));
            $imageName  = $cleanTitle . '-' . time() . '.' . $image->getClientOriginalExtension();
            $image->move($path, $imageName);
            $model->image = $imageName;
        }

        $model->save();

        $data = [
            'success' => true,
            'message' => 'Landing page created successfully.',
            'data'    => $model,
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 201);
        }

        return view('fallback', $data);
    }

    public function update(Request $request, $id)
    {
        $page = LaddingPage::findOrFail($id);

        $request->validate([
            'title'            => 'required|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'meta_keywords'    => 'nullable|string|max:255',
            'tags'             => 'nullable|string',
            'description'      => 'nullable|string',
            'status'           => 'required|in:Active,Inactive',
            'robots'           => 'required|in:index,noindex',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $page->title            = $request->title;
        $page->slug             = Str::slug($request->title);
        $page->meta_keywords    = $request->meta_keywords;
        $page->meta_description = $request->meta_description;
        $page->tags             = $request->tags;
        $page->description      = $request->description;
        $page->status           = $request->status;
        $page->robots           = $request->robots;

        if ($request->hasFile('image')) {
            $path = public_path('uploads/ladding-pages');
            if (!file_exists($path)) mkdir($path, 0777, true);

            $image      = $request->file('image');
            $cleanTitle = strtolower(preg_replace('/\s+/', '-', preg_replace('/[^a-zA-Z0-9\s]/', '', $request->title)));
            $imageName  = $cleanTitle . '-' . time() . '.' . $image->getClientOriginalExtension();
            $image->move($path, $imageName);
            $page->image = $imageName;
        }

        $page->save();

        $data = [
            'success' => true,
            'message' => 'Landing page updated successfully.',
            'data'    => $page,
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 200);
        }

        return view('fallback', $data);
    }

    public function destroy($id)
    {
        $page = LaddingPage::findOrFail($id);

        if ($page->image) {
            $imagePath = public_path('uploads/ladding-pages/' . $page->image);
            if (file_exists($imagePath)) unlink($imagePath);
        }

        $page->delete();

        $data = [
            'success' => true,
            'message' => 'Landing page deleted successfully.',
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 200);
        }

        return view('fallback', $data);
    }
}
