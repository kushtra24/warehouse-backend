<?php

// This is a simple test script to check if the Sanctum authentication is working properly
// Save this as api-auth-test.php in your Laravel project root and run it with PHP

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/bootstrap/app.php';

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// Testing token creation
echo "=== Testing Sanctum Token Creation ===\n";

// First user in the database
$user = User::first();
if (!$user) {
    echo "No users found in the database.\n";
    exit;
}

echo "Found user: " . $user->name . " (" . $user->email . ")\n";

// Create a token for the user
try {
    $token = $user->createToken('test-token')->plainTextToken;
    echo "Successfully created token: " . $token . "\n";
    
    // Parse the token to show its parts
    $parts = explode('|', $token);
    echo "Token ID: " . $parts[0] . "\n";
    echo "Token hash: " . $parts[1] . "\n\n";
} catch (\Exception $e) {
    echo "Error creating token: " . $e->getMessage() . "\n";
    exit;
}

// Check if the token exists in the database
echo "=== Checking Token in Database ===\n";
$tokenModel = \Laravel\Sanctum\PersonalAccessToken::find($parts[0]);
if ($tokenModel) {
    echo "Token found in database with ID: " . $tokenModel->id . "\n";
    echo "Token belongs to: " . $tokenModel->tokenable_type . " ID: " . $tokenModel->tokenable_id . "\n";
} else {
    echo "Token NOT found in database. This indicates a database issue.\n";
}

echo "\n=== Testing Token Authentication ===\n";
echo "To test this token with curl, run:\n\n";
echo "curl -H \"Authorization: Bearer $token\" http://localhost:8000/api/user\n\n";

echo "If you still receive 401 Unauthorized, check:\n";
echo "1. That your frontend includes 'Bearer ' before the token\n";
echo "2. That the token hasn't expired\n";
echo "3. That the CORS configuration is correct for cross-domain requests\n";
echo "4. That the Sanctum middleware is properly configured in your Kernel.php\n";
