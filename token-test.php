<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = \App\Models\User::first();
echo "User: " . $user->name . " (" . $user->email . ")\n";

$token = $user->createToken('test-token')->plainTextToken;
echo "Token: " . $token . "\n";
