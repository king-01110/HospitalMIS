<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login'); // Redirect to login page
    }

    public function signOut()
    {
        Auth::logout();
        return redirect()->route('signin'); // Redirect to sign-in page with password only
    }

    public function showSignInForm()
    {
        return view('auth.login');
    }

    public function signIn(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            return redirect()->intended('/'); // Redirect to intended page after login
        }

        return back()->withErrors(['email' => 'The provided credentials do not match our records.']);
    }



}
