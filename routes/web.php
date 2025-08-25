<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\SetPasswordController;
Route::get('/set-password', [SetPasswordController::class, 'showSetPasswordForm']);
