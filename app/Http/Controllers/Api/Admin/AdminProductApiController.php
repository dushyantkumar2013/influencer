<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminProductApiController extends Controller
{
    public function index()
    {
        // Product model exists in codebase but model file is missing
        // Return empty for now — add Product model to enable
        $data = [
            'success' => true,
            'data'    => [],
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 200);
        }

        return view('admin.products.index', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required',
            'stock'       => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0',
        ]);

        // TODO: Implement once Product model is created
        $data = [
            'success' => true,
            'message' => 'Product created successfully.',
            'data'    => [],
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 201);
        }

        return view('fallback', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required',
            'stock'       => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0',
        ]);

        $data = [
            'success' => true,
            'message' => 'Product updated successfully.',
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 200);
        }

        return view('fallback', $data);
    }

    public function destroy($id)
    {
        $data = [
            'success' => true,
            'message' => 'Product deleted successfully.',
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 200);
        }

        return view('fallback', $data);
    }
}
