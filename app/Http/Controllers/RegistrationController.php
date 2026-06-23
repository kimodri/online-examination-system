<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class RegistrationController extends Controller
{
    // for showing the registration page
    public function viewRegistration(){
        Log::info('GET: Registration Called');
        return view('registration');
    }

    // for submitting registration
    public function submitRegistration(Request $request){
        Log::info('POST: Registration Submitted');

        // Validate. Email must end in @iskolarngbayan.pup.edu.ph and be unique.
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|ends_with:@iskolarngbayan.pup.edu.ph|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.unique' => 'Account already exists.',
        ]);

        // Insert to database using the Query Builder and obtain the ID.
        // Set role initially to 'taker' as a temporary fallback, since they choose it on the next page.
        $userId = DB::table('users')->insertGetId([
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'password'   => Hash::make($validated['password']),
            'role'       => 'taker', 
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Log::info('POST: Registration successfully inserted to DB. User ID: ' . $userId);

        // Auto-login the user
        Auth::loginUsingId($userId);

        return redirect()->route('role.selection');
    }
}