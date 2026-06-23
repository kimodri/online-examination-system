<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    // for showing the login page
    public function viewLogin(){
        Log::info('GET: Login Called');
        return view('login');
    }

    // for submitting login
    public function submitLogin(Request $request){
        Log::info('POST: Login Submitted');

        $credentials = $request->validate([
            'email'    => 'required|string|email',
            'password' => 'required|string',
        ]);

        // Authenticate against the hashed password using the session guard.
        if (Auth::attempt(
            ['email' => $credentials['email'], 'password' => $credentials['password']],
            $request->boolean('remember')
        )) {
            // Prevent session fixation by issuing a fresh session id.
            $request->session()->regenerate();

            Log::info('POST: Login successful');

            // Route to the role-appropriate dashboard.
            return match (Auth::user()->role) {
                'creator' => redirect()->route('creator.dashboard'),
                'taker'   => redirect()->route('taker.dashboard'),
                default   => redirect()->route('login.viewLogin'), // admin handled in a later FR
            };
        }

        // Generic failure — never reveal which field was wrong.
        throw ValidationException::withMessages([
            'email' => 'wrong credentials. try again',
            'password' => 'wrong credentials. try again',
        ]);
    }

    // for logging out
    public function logout(Request $request){
        Log::info('POST: Logout Called');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
