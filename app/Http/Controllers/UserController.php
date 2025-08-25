<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UserController extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function index(Request $request)
  {
    // get all users associated to a company of the logged in user
    $user = Auth::user();
    $users = User::where('company_id', $user->company_id)->paginate(10);
    return response()->json($users);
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
      'email' => 'required|email|unique:users,email',
      'is_admin' => 'sometimes|boolean',
    ]);

    $randomPassword = Str::random(12);
    $user = User::create([
      'name' => $request->name,
      'email' => $request->email,
      'is_admin' => false,
      'password' => bcrypt($randomPassword),
    ]);

    // Generate token for password set
    $token = Str::random(64);
    DB::table('password_reset_tokens')->updateOrInsert(
      ['email' => $user->email],
      [
        'token' => $token,
        'created_at' => now(),
      ]
    );

    // Send email to user
    Mail::to($user->email)->send(new \App\Mail\UserSetPasswordMail($user, $token));

    return response()->json(['message' => 'User created and email sent.'], 201);
  }

  /**
   * Display the specified resource.
   */
  public function show(User $user)
  {
    return response()->json($user);
  }

  /**
   * Show the form for editing the specified resource.
   */
  public function edit(User $user)
  {
    //
  }

  /**
   * Update the specified resource in storage.
   */
  public function update(Request $request, User $user)
  {
    //
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(User $user)
  {
    //
  }
}
