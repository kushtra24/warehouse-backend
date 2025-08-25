<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Address;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
       // Get the page size from request or default to 10
        $perPage = $request->input('per_page', 10);
      
        // Get paginated suppliers
        $page = $request->input('page', 1);
        
        // Get paginated products
        $suppliers = Supplier::paginate($perPage, ['*'], 'page', $page);

        return response()->json($suppliers);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500'
        ]);

        // Get the authenticated user and their company_id
        $user = Auth::user();
        $companyId = $user->company_id;

        // Create supplier with company_id from the user
        $supplierData = array_merge(
            $request->all(),
            ['company_id' => $user->company_id]
        );
        
        $supplier = Supplier::create($supplierData);
        
        if ($request->has('addresses') && !empty($request->addresses)) {
            $addressIds = [];
            
            foreach ($request->addresses as $address) {
                // Create address with company_id instead of client_id
                $addressData = [
                    'company_id' => $companyId,
                    'street' => $address['street'] ?? null,
                    'city' => $address['city'] ?? null,
                    'state' => $address['state'] ?? null,
                    'country' => $address['country'] ?? null,
                    'postalCode' => $address['postalCode'] ?? null,
                ];
                $newAddress = Address::create($addressData);
                $addressIds[] = $newAddress->id;
            }
            
            // Update client with billing_address_id and billing_address_id
            if (count($addressIds) > 0) {
                $supplier->address_id = $addressIds[0];

                // If there's a second address, use it as billing_address_id, otherwise use the first address
                $supplier->billing_address_id = count($addressIds) > 1 ? $addressIds[1] : $addressIds[0];

                $supplier->save();
            }
        }

        return response()->json([
            'message' => 'Supplier created successfully',
            'supplier' => $supplier
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $supplier = Supplier::find($id);

        if (!$supplier) {
            return response()->json([
                'message' => 'Supplier not found'
            ], 404);
        }

        return response()->json($supplier);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Supplier $supplier)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Supplier $supplier)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return response()->json([
            'message' => 'Supplier deleted successfully'
        ], 200);
    }
}
