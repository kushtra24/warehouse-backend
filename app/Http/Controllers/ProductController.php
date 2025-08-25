<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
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

    // Get paginated products of the logged in users company
    $user = Auth::user();
    $products = Product::where('company_id', $user->company_id)->paginate($perPage, ['*'], 'page', $page);

    return response()->json($products);
  }

  public function selectProducts()
  {
    //get all products of the logged in users company
    $user = Auth::user();
    $products = Product::where('company_id', $user->company_id)->get();
    return response()->json($products);
  }

  /**
   * Show the form for creating a new resource.
   */
  public function create()
  {
    // Not used in API
  }

  /**
   * Store a newly created resource in storage.
   */
  public function store(Request $request)
  {
    $request->validate([
      'name' => 'required|string|max:255',
      'price' => 'required|numeric',
      'description' => 'nullable|string',
      'sku' => 'nullable|string|max:100',
      'stock' => 'nullable|integer'
    ]);

    // Get the authenticated user and their company
    $user = Auth::user();
    $company = $user->company;

    // Check if company has reached product limit
    if ($company->hasReachedProductLimit()) {
      return response()->json([
        'message' => 'Product limit reached. Please contact administrator to increase your limit.'
      ], 403);
    }

    // Create product with company_id from the user
    $productData = array_merge(
      $request->all(),
      ['company_id' => $user->company_id]
    );

    $product = Product::create($productData);

    return response()->json([
      'message' => 'Product created successfully',
      'product' => $product
    ], 201);
  }

  /**
   * Display the specified resource.
   * 
   * This method finds a product either by ID or SKU/barcode
   */
  public function show($id)
  {
    // check if user is logged in
    $user = Auth::user();
    if (!$user) {
      return response()->json(['message' => 'Unauthorized'], 401);
    }

    // Try to find the product by ID first
    $product = Product::find($id);

    // If not found by ID, try to find by SKU/barcode
    if (!$product) {
      $product = Product::where('barcode', $id)->first();
    }

    // If still not found, return 404
    if (!$product) {
      return response()->json([
        'message' => 'Product not found'
      ], 404);
    }

    return response()->json($product);
  }

  /**
   * Show the form for editing the specified resource.
   */
  public function edit(Product $product)
  {
    //
  }

  /**
   * Update the specified resource in storage.
   */
  public function update(Request $request, Product $product)
  {
    //
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(Product $product)
  {
    $product->delete();

    return response()->json([
      'message' => 'Product deleted successfully'
    ], 200);
  }
}
