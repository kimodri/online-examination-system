<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\SubjectController;
use Illuminate\Support\Facades\Route;

// Landing page route
Route::get('/', function () {
    return view('welcome');
});

// Routes for registration
Route::group(['prefix' => 'register'], function() {
    Route::get('/', [RegistrationController::class, 'viewRegistration'])->name('registration.viewRegistration');
    Route::post('/', [RegistrationController::class, 'submitRegistration'])->name('registration.submitRegistration');
});

// Routes for Login
Route::group(['prefix' => 'login'], function(){
    Route::get('/', [LoginController::class, 'viewLogin'])->name('login.viewLogin');
    Route::post('/', [LoginController::class, 'submitLogin'])->name('login.submitLogin');
});


// Authenticated routes
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Taker-only features
    Route::middleware('role:taker')->get('/taker/dashboard', [DashboardController::class, 'takerDashboard'])->name('taker.dashboard');

    // Creator-only features
    Route::middleware('role:creator')->group(function () {
        Route::get('/creator/dashboard', [DashboardController::class, 'creatorDashboard'])->name('creator.dashboard');

        // FR-2.1 — Create a subject with an auto-generated class code
        Route::group(['prefix' => 'subjects'], function () {
            Route::get('/create', [SubjectController::class, 'viewCreateSubject'])->name('subject.viewCreateSubject');
            Route::post('/', [SubjectController::class, 'submitCreateSubject'])->name('subject.submitCreateSubject');
        });
    });
});
