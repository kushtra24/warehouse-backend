<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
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
        // Get sort parameters (support both sort_by and sort_field for compatibility)
        $sortBy = $request->input('sort_field', $request->input('sort_by', 'created_at'));
        $sortOrder = $request->input('sort_order', 'desc');

        // Validate sort order
        if (!in_array(strtolower($sortOrder), ['asc', 'desc'])) {
            $sortOrder = 'desc'; // Default to desc if invalid
        }

        // Validate the sort field to prevent SQL injection
        $allowedSortFields = [
            'invoice_number', 'date','total', 'status', 'companyName'
        ];
        
        if (!in_array($sortBy, $allowedSortFields)) {
            $sortBy = 'created_at'; // Default to created_at if invalid field
        }

        // Get the authenticated user's company_id
        $user = \Illuminate\Support\Facades\Auth::user();
        $companyId = $user->company_id;

        // Get paginated invoices filtered by company_id with sorting
        $invoices = Invoice::where('company_id', $companyId)
            ->with(['products', 'client'])
            ->orderBy($sortBy, $sortOrder)
            ->paginate($perPage, ['*'], 'page', $page);

        return response()->json($invoices);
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
            'client_id' => 'required|exists:clients,id',
            'invoice_number' => 'required|string|unique:invoices',
            'date' => 'required|date',
            'due_date' => 'required|date',
            'subtotal' => 'required|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'status' => 'required|string|in:draft,sent,paid,cancelled',
            'notes' => 'nullable|string',
            'products' => 'nullable|array',
            'products.*.id' => 'nullable|exists:products,id',
            'products.*.name' => 'required_without:products.*.id|string',
            'products.*.description' => 'nullable|string',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.unit_price' => 'required|numeric|min:0',
        ]);

        // Get the authenticated user and their company_id
        $user = \Illuminate\Support\Facades\Auth::user();
        $companyId = $user->company_id;

        // Create the invoice
        $invoice = Invoice::create(array_merge(
            $request->except('products'),
            ['company_id' => $companyId]
        ));

        // Add products to the invoice if provided
        if ($request->has('products') && !empty($request->products)) {
            foreach ($request->products as $productData) {
                // Check if we have a product id, if not we need to find it by name
                $productId = $productData['id'] ?? null;
                
                if (!$productId && isset($productData['name'])) {
                    // Try to find the product by name in the company's products
                    $existingProduct = \App\Models\Product::where('company_id', $companyId)
                        ->where('name', $productData['name'])
                        ->first();
                    
                    if ($existingProduct) {
                        $productId = $existingProduct->id;
                    } else {
                        // Create a new product if it doesn't exist
                        $newProduct = \App\Models\Product::create([
                            'company_id' => $companyId,
                            'name' => $productData['name'],
                            'description' => $productData['description'] ?? '',
                            'unit_price' => $productData['unit_price'] ?? 0,
                            'price' => $productData['unit_price'] ?? 0,
                            // Add other required fields with defaults if needed
                        ]);
                        $productId = $newProduct->id;
                    }
                }
                
                if ($productId) {
                    $quantity = $productData['quantity'] ?? 1;
                    $unitPrice = $productData['unit_price'] ?? 0;
                    $total = $quantity * $unitPrice;
                    
                    $invoice->products()->attach($productId, [
                        'description' => $productData['description'] ?? '',
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'total' => $total
                    ]);
                }
            }
        }

        // Load the related products
        $invoice->load('products');

        return response()->json([
            'message' => 'Invoice created successfully',
            'invoice' => $invoice
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $invoice = Invoice::with(['products', 'client', 'client.billingAddress', 'company', 'company.address'])->find($id);

        if (!$invoice) {
            return response()->json([
                'message' => 'Invoice not found'
            ], 404);
        }

        return response()->json($invoice);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Invoice $invoice)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Invoice $invoice)
    {
        // Get the authenticated user and their company_id
        $user = \Illuminate\Support\Facades\Auth::user();
        $companyId = $user->company_id;

        // Check if invoice belongs to user's company
        if ($invoice->company_id !== $companyId) {
            return response()->json([
                'message' => 'Unauthorized access'
            ], 403);
        }

        $request->validate([
            'client_id' => 'nullable|exists:clients,id',
            'invoice_number' => 'nullable|string|unique:invoices,invoice_number,'.$invoice->id,
            'date' => 'nullable|date',
            'due_date' => 'nullable|date',
            'subtotal' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'total' => 'nullable|numeric|min:0',
            'status' => 'nullable|string|in:draft,sent,paid,cancelled',
            'notes' => 'nullable|string',
            'products' => 'nullable|array',
            'products.*.id' => 'nullable|exists:products,id',
            'products.*.name' => 'required_without:products.*.id|string',
            'products.*.description' => 'nullable|string',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.unit_price' => 'required|numeric|min:0',
        ]);

        // Update invoice with the provided details
        $invoice->update($request->except('products'));

        // Update products if provided
        if ($request->has('products')) {
            // Get existing product IDs to calculate what to remove
            $existingProductIds = $invoice->products->pluck('id')->toArray();
            $newProductIds = [];
            
            foreach ($request->products as $productData) {
                $productId = $productData['id'] ?? null;
                
                if (!$productId && isset($productData['name'])) {
                    // Try to find the product by name in the company's products
                    $existingProduct = \App\Models\Product::where('company_id', $companyId)
                        ->where('name', $productData['name'])
                        ->first();
                    
                    if ($existingProduct) {
                        $productId = $existingProduct->id;
                    } else {
                        // Create a new product if it doesn't exist
                        $newProduct = \App\Models\Product::create([
                            'company_id' => $companyId,
                            'name' => $productData['name'],
                            'description' => $productData['description'] ?? '',
                            'unit_price' => $productData['unit_price'] ?? 0,
                            'price' => $productData['unit_price'] ?? 0,
                            // Add other required fields with defaults
                        ]);
                        $productId = $newProduct->id;
                    }
                }
                
                if ($productId) {
                    $quantity = $productData['quantity'] ?? 1;
                    $unitPrice = $productData['unit_price'] ?? 0;
                    $total = $quantity * $unitPrice;
                    
                    $invoice->products()->syncWithoutDetaching([
                        $productId => [
                            'description' => $productData['description'] ?? '',
                            'quantity' => $quantity,
                            'unit_price' => $unitPrice,
                            'total' => $total
                        ]
                    ]);
                    
                    $newProductIds[] = $productId;
                }
            }
            
            // Remove products that are no longer in the list
            $productsToRemove = array_diff($existingProductIds, $newProductIds);
            if (!empty($productsToRemove)) {
                $invoice->products()->detach($productsToRemove);
            }
        }

        // Refresh the model with the updated data
        $invoice->load(['products', 'client']);

        return response()->json([
            'message' => 'Invoice updated successfully',
            'invoice' => $invoice
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Invoice $invoice)
    {
        $invoice->delete();

        return response()->json([
            'message' => 'Invoice deleted successfully'
        ], 200);
    }
    
    public function getAllInvoicesOfClient(Request $request) {
        // Get pagination parameters
        $perPage = $request->input('per_page', 10);
        $page = $request->input('page', 1);
        $clientId = $request->input('clientId', 1);

        // Get paginated invoices for the client ordered by created_at in descending order
        $invoices = Invoice::where('client_id', $clientId)
                          ->orderBy('created_at', 'desc')
                          ->paginate($perPage, ['*'], 'page', $page);

        return response()->json($invoices);
    }
}
