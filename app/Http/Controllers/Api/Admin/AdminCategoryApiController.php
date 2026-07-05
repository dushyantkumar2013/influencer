<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;

class AdminCategoryApiController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('created_at', 'desc')->get();

        $data = [
            'success' => true,
            'data'    => $categories,
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 200);
        }

        return view('admin.categories.index', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'alt_tag'     => 'nullable|string|max:255',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $image_name = null;
        if ($request->hasFile('image')) {
            $image       = $request->file('image');
            $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
            $extension   = $image->getClientOriginalExtension();
            $safeName    = preg_replace('/[^A-Za-z0-9\-]/', '_', $originalName);
            $image_name  = $safeName . '_' . time() . '.' . $extension;
            $image->move(public_path('/product'), $image_name);
        }

        $category = Category::create([
            'name'        => $request->name,
            'slug'        => Str::slug($request->name),
            'description' => $request->description,
            'image'       => $image_name,
            'alt_tag'     => $request->alt_tag,
            'status'      => 'active',
        ]);

        $data = [
            'success' => true,
            'message' => 'Category created successfully.',
            'data'    => $category,
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 201);
        }

        return view('fallback', $data);
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'alt_tag'     => 'nullable|string|max:255',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $image_name = $category->image;
        if ($request->hasFile('image')) {
            // Delete old image
            if ($category->image && file_exists(public_path('product/' . $category->image))) {
                unlink(public_path('product/' . $category->image));
            }

            $image       = $request->file('image');
            $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
            $extension   = $image->getClientOriginalExtension();
            $safeName    = preg_replace('/[^A-Za-z0-9\-]/', '_', $originalName);
            $image_name  = $safeName . '_' . time() . '.' . $extension;
            $image->move(public_path('/product'), $image_name);
        }

        $category->update([
            'name'        => $request->name,
            'slug'        => Str::slug($request->name),
            'description' => $request->description,
            'image'       => $image_name,
            'alt_tag'     => $request->alt_tag,
        ]);

        $data = [
            'success' => true,
            'message' => 'Category updated successfully.',
            'data'    => $category,
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 200);
        }

        return view('fallback', $data);
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        $data = [
            'success' => true,
            'message' => 'Category deleted successfully.',
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 200);
        }

        return view('fallback', $data);
    }
}
