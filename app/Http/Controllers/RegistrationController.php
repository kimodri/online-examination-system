<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class RegistrationController extends Controller
{
    public function viewRegistration(){
        Log::info('GET: Registration Called');
        return view('registration');
    }

    public function submitRegistration(Request $request){
        Log::info('POST: Registration Submitted');

        // Validate. Email must end in @iskolarngbayan.pup.edu.ph and be unique;
        // role is restricted to the two self-service roles (admin is excluded).
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|ends_with:@iskolarngbayan.pup.edu.ph|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role'     => 'required|in:creator,taker',
        ]);

        // Insert to database using the Query Builder. The password is hashed and
        // timestamps are stamped manually (the Query Builder does not auto-fill them).
        DB::table('users')->insert([
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'password'   => Hash::make($validated['password']),
            'role'       => $validated['role'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Log::info('POST: Registration sucessfully inserted to DB');

        // return redirect()->route('login.viewLogin');
        return ("hello" . $request->name . ", your registration was successful. Please log in.");
            // ->with('status', 'Registration successful. Please log in.');
    }
}