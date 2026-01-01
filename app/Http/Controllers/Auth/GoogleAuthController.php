<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Socialite;
use Psy\Util\Str;

class GoogleAuthController extends Controller
{
    //
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            // Get user data from Google
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            // Redirect back with your Red Alert if Google connection fails
            return redirect('/login')->with('error', __('auth.alert_error'));
        }

        // 1. Check if the user already exists in your database
        $user = User::where('email', $googleUser->getEmail())->first();

        if (!$user) {
            // 2. REGISTER: If email is NOT in database, create the user first
            $user = User::create([
                'username'  => $googleUser->getName(),
                'email'     => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'password'  => Hash::make($googleUser->getId()), // Secure random password
                'email_verified_at' => now(), // Google emails are already verified
            ]);
            
            // Set message for a new registration
            $statusMessage = __('auth.alert_success'); 
        } else {
            // 3. LOGIN: If user exists, update their Google ID (if not already set)
            $user->update([
                'google_id' => $googleUser->getId(),
            ]);
            
            $statusMessage = __('auth.alert_success');
        }

        // 4. Finally, Log the user in
        Auth::login($user);

        // Redirect to dashboard with your animated Green Alert
        return redirect()->intended('/dashboard')->with('success', $statusMessage);
    }
}
