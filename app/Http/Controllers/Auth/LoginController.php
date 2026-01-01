<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    //
    public function showLogin()
    {
        return view('auth.login'); // Your login view file
    }

    public function login(Request $request)
    {
        // 1. Validate Input
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // 2. Attempt Login
        if (Auth::attempt($credentials, $request->boolean('remember'))) {

            // Security: Prevent Session Fixation
            $request->session()->regenerate();

            // SUCCESS ALERT: Triggers the Green Alert in the user's language
            return redirect()->intended('/dashboard')
                ->with('success', __('auth.alert_success'));
        }

        // 3. Failed Login Response
        // Use back()->with('error', ...) to trigger your Red Alert component
        return back()
            ->withErrors([
                'email' => __('auth.failed'), // Uses standard Laravel "credentials match" translation
            ])
            ->with('error', __('auth.alert_error')) // Triggers the Red Alert box
            ->withInput($request->only('email'));
    }
}
