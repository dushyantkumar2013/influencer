<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = Company::all();
        return response()->json([
            'success' => true,
            'data' => $companies
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'subdomain' => 'required|string|unique:companies',
            'email_domain' => 'nullable|string|unique:companies',
            'settings' => 'nullable|json',
            'is_active' => 'boolean'
        ]);

        $company = Company::create($validated);
        return response()->json([
            'success' => true,
            'data' => $company
        ], 201);
    }

    public function show($id)
    {
        $company = Company::find($id);
        if (!$company) {
            return response()->json([
                'success' => false,
                'message' => 'Company not found'
            ], 404);
        }
        return response()->json([
            'success' => true,
            'data' => $company
        ]);
    }

    public function update(Request $request, $id)
    {
        $company = Company::find($id);
        if (!$company) {
            return response()->json([
                'success' => false,
                'message' => 'Company not found'
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'string',
            'subdomain' => 'string|unique:companies,subdomain,' . $id,
            'email_domain' => 'nullable|string|unique:companies,email_domain,' . $id,
            'settings' => 'nullable|json',
            'is_active' => 'boolean'
        ]);

        $company->update($validated);
        return response()->json([
            'success' => true,
            'data' => $company
        ]);
    }

    public function destroy($id)
    {
        $company = Company::find($id);
        if (!$company) {
            return response()->json([
                'success' => false,
                'message' => 'Company not found'
            ], 404);
        }

        $company->delete();
        return response()->json([
            'success' => true,
            'message' => 'Company deleted successfully'
        ]);
    }
}
