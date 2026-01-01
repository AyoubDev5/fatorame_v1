<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    //
    public function showRegister()
    {
        return view('auth.register'); // Your register view file
    }

    public function register(Request $request)
    {
        // 1. Validate Input
        $validated = $request->validate([
            'username' => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // 2. Create User
        $user = User::create([
            'username' => $validated['username'], // Ensure 'username' is in your $fillable model array
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']), // Hash the original password
        ]);

        // 3. Auto Login & Redirect
        Auth::login($user);
        if (Auth::check()) {
            return redirect()->intended('/dashboard')
                ->with('success', __('auth.alert_success'));
        }
        else {
            return redirect()->route('login')
                ->with('error', __('auth.alert_error'));
        }
    }
}
