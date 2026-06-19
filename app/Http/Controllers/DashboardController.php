<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function creatorDashboard(){
        $subjects = DB::table('subjects')
            ->where('creator_id', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        return view('dashboard.creator', ['subjects' => $subjects]);
    }

    public function takerDashboard(){
        // return view('taker.dashboard');
        return 'dashboard';
    }
}
