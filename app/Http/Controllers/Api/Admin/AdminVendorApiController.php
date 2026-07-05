<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Vendor;

class AdminVendorApiController extends Controller
{
    public function index()
    {
        $vendors = Vendor::orderBy('created_at', 'desc')->get();

        $data = [
            'success' => true,
            'data'    => $vendors,
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 200);
        }

        return view('admin.vendors.index', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:vendors,email',
            'phone'        => 'required|string|max:20',
            'company_name' => 'nullable|string|max:255',
            'password'     => 'required|string|min:8',
            'status'       => 'required|in:active,inactive',
        ]);

        $vendor = Vendor::create([
            'name'         => $request->name,
            'email'        => $request->email,
            'phone'        => $request->phone,
            'company_name' => $request->company_name,
            'password'     => Hash::make($request->password),
            'status'       => $request->status,
        ]);

        $data = [
            'success' => true,
            'message' => 'Brand created successfully.',
            'data'    => $vendor,
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 201);
        }

        return view('fallback', $data);
    }

    public function update(Request $request, $id)
    {
        $vendor = Vendor::findOrFail($id);

        $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:vendors,email,' . $id,
            'phone'        => 'required|string|max:20',
            'company_name' => 'nullable|string|max:255',
            'status'       => 'required|in:active,inactive',
        ]);

        $vendor->update([
            'name'         => $request->name,
            'email'        => $request->email,
            'phone'        => $request->phone,
            'company_name' => $request->company_name,
            'status'       => $request->status,
        ]);

        $data = [
            'success' => true,
            'message' => 'Brand updated successfully.',
            'data'    => $vendor,
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 200);
        }

        return view('fallback', $data);
    }

    public function destroy($id)
    {
        $vendor = Vendor::findOrFail($id);
        $vendor->delete();

        $data = [
            'success' => true,
            'message' => 'Brand deleted successfully.',
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 200);
        }

        return view('fallback', $data);
    }

    public function changeStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:active,inactive',
        ]);

        $vendor = Vendor::findOrFail($id);
        $vendor->status = $request->status;
        $vendor->save();

        $data = [
            'success' => true,
            'message' => 'Status updated successfully.',
            'data'    => $vendor,
        ];

        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json($data, 200);
        }

        return view('fallback', $data);
    }
}
