<?php


use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Http\Controllers\SetPasswordController;

// Debug route - no authentication required
Route::get('/debug', function (Request $request) {
    return response()->json([
        'message' => 'API is working',
        'auth_header' => $request->header('Authorization'),
        'received_headers' => collect($request->headers->all())
            ->map(function ($item) {
                return is_array($item) ? implode(', ', $item) : $item;
            }),
        'has_bearer_token' => str_starts_with($request->header('Authorization') ?? '', 'Bearer '),
        'time' => now()->toDateTimeString(),
        'cookies' => $request->cookies->all()
    ]);
});

// Sanctum authentication routes for SPA
Route::post('/login', function (Request $request) {
	$request->validate([
		'email' => 'required|email',
		'password' => 'required',
	]);

	if (!Auth::attempt($request->only('email', 'password'))) {
		return response()->json(['message' => 'Invalid credentials'], 401);
	}

	$user = User::where('email', $request->email)->first();
	
	// Delete existing tokens
	$user->tokens()->delete();
	
	// Generate a Sanctum token for the authenticated user
	$token = $user->createToken('auth-token')->plainTextToken;
  
	return response()->json([
		'token' => $token,
		'token_type' => 'Bearer',
		'message' => 'Authentication successful'
	]);
});

Route::post('/set-password', [SetPasswordController::class, 'setPassword']);

Route::post('/logout', function (Request $request) {
	Auth::guard('web')->logout();
	$request->session()->invalidate();
	$request->session()->regenerateToken();
	return response()->json(['message' => 'Logged out']);
});

Route::get('/user', function (Request $request) {
	return $request->user();
})->middleware('auth:sanctum');


Route::middleware('auth:sanctum')->group(function () {
	Route::apiResource('clients', App\Http\Controllers\ClientController::class);
	Route::apiResource('invoices', App\Http\Controllers\InvoiceController::class);
	Route::apiResource('products', App\Http\Controllers\ProductController::class);
	Route::apiResource('shipments', App\Http\Controllers\ShipmentController::class);
	Route::apiResource('suppliers', App\Http\Controllers\SupplierController::class);
	Route::apiResource('users', App\Http\Controllers\UserController::class);
	Route::get('/shipementSelectProducts', [App\Http\Controllers\ProductController::class, 'selectProducts']);
	Route::get('/getClientByName', [App\Http\Controllers\ClientController::class, 'getClientByName']);
	Route::get('/fetchAllInvoicesOfClient', [App\Http\Controllers\InvoiceController::class, 'getAllInvoicesOfClient']);
	Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'getDashboardData']);
});

// Admin routes
Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    Route::post('/companies', [App\Http\Controllers\Admin\CompanyController::class, 'store']);
    Route::put('/companies/{company}', [App\Http\Controllers\Admin\CompanyController::class, 'update']);
});
