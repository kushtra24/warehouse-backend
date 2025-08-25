<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ShipmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Get the authenticated user and their company_id
        $user = Auth::user();
        $companyId = $user->company_id;

        // Get the page size from request or default to 10
        $perPage = $request->input('per_page', 10);

        // Get the page number from request (Laravel automatically handles this with paginate)
        $page = $request->input('page', 1);

        // Get paginated shipments filtered by company_id
        $shipments = Shipment::where('company_id', $companyId)
            ->paginate($perPage, ['*'], 'page', $page);

        return response()->json($shipments);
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
            'client' => 'required|array',
            'client.id' => 'required|exists:clients,id',
            'products' => 'required|array',
            'products.*.name' => 'required|string',
            'products.*.price' => 'required|numeric',
            'products.*.quantity' => 'required|numeric',
            'products.*.unitPrice' => 'required|numeric',
            'invoice' => 'required|array',
            'invoice.invoice_number' => 'required|string',
            'invoice.date' => 'required|date',
            'invoice.due_date' => 'required|date',
            'invoice.subtotal' => 'required|numeric',
            'invoice.tax_rate' => 'required|numeric',
            'invoice.tax_amount' => 'required|numeric',
            'invoice.total' => 'required|numeric',
            'invoice.status' => 'required|string',
        ]);

        // Get the authenticated user and their company_id
        $user = Auth::user();
        $companyId = $user->company_id;
        
        // Extract data from request
        $clientData = $request->input('client');
        $productsData = $request->input('products');
        $invoiceData = $request->input('invoice');
        
        // Create invoice with the provided details
        $invoice = Invoice::create([
            'company_id' => $companyId,
            'client_id' => $clientData['id'],
            'invoice_number' => $invoiceData['invoice_number'],
            'date' => new Carbon($invoiceData['date']),
            'due_date' => new Carbon($invoiceData['due_date']),
            'subtotal' => $invoiceData['subtotal'],
            'tax_rate' => $invoiceData['tax_rate'],
            'tax' => $invoiceData['tax_amount'],
            'total' => $invoiceData['total'],
            'status' => $invoiceData['status'],
            'notes' => $invoiceData['notes'] ?? '',
        ]);
        
        // Set today's date for shipment_date
        $today = Carbon::now();
        
        // Prepare shipment data with all required fields
        $shipmentData = [
            'company_id' => $companyId,
            'client_id' => $clientData['id'],
            'invoice_id' => $invoice->id,
            'shipment_date' => $today,
            'status' => $invoiceData['status'] ?? 'pending',
        ];
      
        
        // Try creating a shipment using manual DB inserts instead of create
        $shipment = new Shipment();
        $shipment->company_id = $companyId;
        $shipment->client_id = $clientData['id'];
        $shipment->invoice_id = $invoice->id;
        $shipment->shipment_date = $today;
        $shipment->status = $invoiceData['status'] ?? 'pending';
        $shipment->save();
        
        // Attach products to the shipment and invoice using attach for each
        if (!empty($productsData)) {
            foreach ($productsData as $product) {
                // Check if we have a product id, if not we need to find it by name
                $productId = $product['id'] ?? null;
                if (!$productId && isset($product['name'])) {
                    // Try to find the product by name in the company's products
                    $existingProduct = \App\Models\Product::where('company_id', $companyId)
                        ->where('name', $product['name'])
                        ->first();
                    if ($existingProduct) {
                        $productId = $existingProduct->id;
                    } else {
                        // Create a new product if it doesn't exist
                        $newProduct = \App\Models\Product::create([
                            'company_id' => $companyId,
                            'name' => $product['name'],
                            'description' => $product['description'] ?? '',
                            'price' => $product['price'] ?? 0,
                            'unit_price' => $product['unitPrice'] ?? 0,
                            'stock' => ($product['stock'] ?? 0) - ($product['quantity'] ?? 0),
                        ]);
                        $productId = $newProduct->id;
                    }
                }
                if ($productId) {
                    $shipment->products()->attach($productId, [
                        'quantity' => $product['quantity'] ?? 1,
                        'price' => $product['price'] ?? null,
                    ]);
                    // Attach to invoice
                    $invoice->products()->attach($productId, [
                        'description' => $product['description'] ?? '',
                        'quantity' => $product['quantity'] ?? 1,
                        'unit_price' => $product['unitPrice'] ?? 0,
                        'total' => ($product['unitPrice'] ?? 0) * ($product['quantity'] ?? 1)
                    ]);
                }
            }
        }
        
        return response()->json([
            'message' => 'Shipment and invoice created successfully',
            'shipment' => $shipment,
            'invoice' => $invoice
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Get the authenticated user and their company_id
        $user = Auth::user();
        $companyId = $user->company_id;

        // Try to find the shipment by ID first
        $shipment = Shipment::where('company_id', $companyId)->find($id);

        // If not found by ID, try to find by tracking number
        if (!$shipment) {
            $shipment = Shipment::where('company_id', $companyId)
                ->where('tracking_number', $id)
                ->first();
        }
        
        // If still not found, return 404
        if (!$shipment) {
            return response()->json([
                'message' => 'Shipment not found'
            ], 404);
        }

        // Load the related data
        $shipment->load(['products', 'client', 'invoice']);

        return response()->json($shipment);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Shipment $shipment)
    {
        // Get the authenticated user and their company_id
        $user = Auth::user();
        $companyId = $user->company_id;

        // Check if shipment belongs to user's company
        if ($shipment->company_id !== $companyId) {
            return response()->json([
                'message' => 'Unauthorized access'
            ], 403);
        }

        return response()->json($shipment);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Shipment $shipment)
    {
        // Get the authenticated user and their company_id
        $user = Auth::user();
        $companyId = $user->company_id;

        // Check if shipment belongs to user's company
        if ($shipment->company_id !== $companyId) {
            return response()->json([
                'message' => 'Unauthorized access'
            ], 403);
        }

        $shipment->update($request->all());

        return response()->json([
            'message' => 'Shipment updated successfully',
            'shipment' => $shipment
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Shipment $shipment)
    {
        // Get the authenticated user and their company_id
        $user = Auth::user();
        $companyId = $user->company_id;

        // Check if shipment belongs to user's company
        if ($shipment->company_id !== $companyId) {
            return response()->json([
                'message' => 'Unauthorized access'
            ], 403);
        }

        // Delete the connected invoice if it exists
        if ($shipment->invoice) {
            $shipment->invoice->delete();
        }
        $shipment->delete();

        return response()->json([
            'message' => 'Shipment and connected invoice deleted successfully'
        ], 200);
    }
}
