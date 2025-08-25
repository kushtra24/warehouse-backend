<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CompanyController extends Controller
{
    /**
     * Create a new company with initial user and product limit
     */
    public function store(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'product_limit' => 'required|integer|min:1',
            'user_name' => 'required|string|max:255',
            'user_email' => 'required|email|unique:users,email',
            'user_password' => 'required|string|min:8',
        ]);

        // Create company
        $company = Company::create([
            'name' => $request->company_name,
            'product_limit' => $request->product_limit,
        ]);

        // Create initial user for company
        $user = User::create([
            'name' => $request->user_name,
            'email' => $request->user_email,
            'password' => Hash::make($request->user_password),
            'company_id' => $company->id,
        ]);

        return response()->json([
            'message' => 'Company and user created successfully',
            'company' => $company,
            'user' => $user
        ], 201);
    }

    /**
     * Update company details including product limit
     */
    public function update(Request $request, Company $company)
    {
        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'product_limit' => 'sometimes|required|integer|min:1',
        ]);

        $company->update($request->only(['name', 'product_limit']));

        return response()->json([
            'message' => 'Company updated successfully',
            'company' => $company
        ]);
    }
}