<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function viewRegisterAdmin()
    {
        return view('admin.register');
    }

    public function submitRegisterAdmin(Request $request)
    {
        // Validate and process registration data
        // 
        return redirect()->route('admin.login')->with('success', 'Registration successful. Please log in.');
    }

    public function viewLoginAdmin()
    {
        return view('admin.login');
    }

    public function submitLoginAdmin(Request $request)
    {
        // Validate and process login data
        // ...
        return redirect()->route('admin.management')->with('success', 'Login successful.');
    }

    public function viewManagement()
    {
        return view('admin.management');
    }
}
