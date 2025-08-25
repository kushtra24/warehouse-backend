<?php
// Save this as cli-api-test.php

// Replace with the token you received from the login response
$token = 'YOUR_TOKEN_HERE';

// URL to test
$url = 'http://localhost:8000/api/user';

// Initialize cURL session
$ch = curl_init($url);

// Set cURL options
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Accept: application/json',
    'Authorization: Bearer ' . $token
]);

// Execute cURL request
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

// Close cURL session
curl_close($ch);

// Output results
echo "HTTP Response Code: " . $httpCode . "\n";
echo "Response Body:\n" . $response . "\n";
