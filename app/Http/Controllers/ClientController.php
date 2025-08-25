<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Address;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Get the page size from request or default to 10
        $perPage = $request->input('per_page', 10);
        
        // Get the page number from request (Laravel automatically handles this with paginate)
        $page = $request->input('page', 1);
        
        // Get the authenticated user's company_id
        $companyId = Auth::user()->company_id;
        
        // Get paginated clients filtered by company_id
        $clients = Client::where('company_id', $companyId)
                         ->paginate($perPage, ['*'], 'page', $page);

        return response()->json($clients);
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
            'phone' => 'nullable|string|max:20',
            'iban' => 'required|string',
        ]);

        // Get the authenticated user and their company_id
        $user = Auth::user();
        $companyId = $user->company_id;
        
        // Create client with company_id from the user
        $clientData = array_merge(
            $request->all(),
            ['company_id' => $companyId]
        );
        
        // Create client without addresses first
        $client = Client::create($clientData);

        // Handle addresses and set billing_address_id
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
                $client->address_id = $addressIds[0];
                
                // If there's a second address, use it as billing_address_id, otherwise use the first address
                $client->billing_address_id = count($addressIds) > 1 ? $addressIds[1] : $addressIds[0];
                
                $client->save();
            }
        }
        
        return response()->json([
            'message' => 'Client created successfully',
            'client' => $client
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Get the authenticated user's company_id
        $companyId = Auth::user()->company_id;
        
        $client = Client::where('id', $id)
                        ->where('company_id', $companyId)
                        ->first();

        if (!$client) {
            return response()->json([
                'message' => 'Client not found'
            ], 404);
        }

        return response()->json($client);
    }

    public function showClientByName($name)
    {
        // Get the authenticated user's company_id
        $companyId = Auth::user()->company_id;
        
        $client = Client::where('name', $name)
                        ->where('company_id', $companyId)
                        ->first();

        if (!$client) {
            return response()->json([
                'message' => 'Client not found'
            ], 404);
        }

        return response()->json($client);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Client $client)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Client $client)
    {
        // Get the authenticated user's company_id
        $companyId = Auth::user()->company_id;
        
        // Check if client belongs to user's company
        if ($client->company_id != $companyId) {
            return response()->json([
                'message' => 'Unauthorized access to this client'
            ], 403);
        }
        
        // ...existing code for update logic...
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client)
    {
        // Get the authenticated user's company_id
        $companyId = Auth::user()->company_id;
        
        // Check if client belongs to user's company
        if ($client->company_id != $companyId) {
            return response()->json([
                'message' => 'Unauthorized access to this client'
            ], 403);
        }
        
        $client->delete();

        return response()->json([
            'message' => 'Client deleted successfully'
        ], 200);
    }

    /**
     * Get clients by partial name match for autocomplete.
     */
    public function getClientByName(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:1|max:255',
        ]);

        $query = $request->input('query');
        $limit = $request->input('limit', 10);

        // Get the authenticated user and their company_id
        $user = Auth::user();
        $companyId = $user->company_id;
        
        // Find clients by partial name match within the user's company
        // Include billing address relationship for invoice generation
        $clients = Client::with('billingAddress')
            ->where('company_id', $companyId)
            ->where('companyName', 'LIKE', "%{$query}%")
            ->limit($limit)
            ->get([
                'id', 
                'companyName', 
                'firstName',
                'lastName',
                'email', 
                'phone',
                'taxId',
                'billing_address_id'
            ]);

        return response()->json($clients);
    }
}
