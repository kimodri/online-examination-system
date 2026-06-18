<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function creatorDashboard(){
        // return view('creator.dashboard');
        return 'dashboard';
    }

    public function takerDashboard(){
        // return view('taker.dashboard');
        return 'dashboard';
    }
}
