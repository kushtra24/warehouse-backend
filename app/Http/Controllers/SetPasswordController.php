<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Mail\UserSetPasswordMail;
use Illuminate\Support\Facades\Log;

class SetPasswordController extends Controller
{
  /**
   * Show the form for setting a new password.
   */
  public function showSetPasswordForm(Request $request)
  {
    $token = $request->query('token');
    $email = $request->query('email');
    return view('auth.set_password', compact('token', 'email'));
  }


  /**
   * Set a new password for the user.
   */
  public function setPassword(Request $request)
  {
    $request->validate([
      'email' => 'required|email',
      'token' => 'required',
      'password' => 'required|min:8',
    ]);

    Log::error('yes',);

    $record = DB::table('password_reset_tokens')
      ->where('email', $request->email)
      ->where('token', $request->token)
      ->first();

    if (!$record) {
      return back()->withErrors(['token' => 'Invalid or expired token.']);
    }

    $user = User::where('email', $request->email)->firstOrFail();
    Log::error('Password reset attempt', ['email' => $user]);
    $user->password = Hash::make($request->password);
    $user->save();

    DB::table('password_reset_tokens')->where('email', $request->email)->delete();

    return response()->json(['message' => 'Password has been set successfully. You can now log in.']);
  }
}
