<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegistrationController;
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


// TODO:
// // Authenticated routes
// Route::middleware(['auth'])->group(function () {
//     Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

//     // Role-scoped dashboards (placeholders for now)
//     Route::middleware('role:creator')->get('/creator/dashboard', [DashboardController::class, 'creatorDashboard'])->name('creator.dashboard');
//     Route::middleware('role:taker')->get('/taker/dashboard', [DashboardController::class, 'takerDashboard'])->name('taker.dashboard');
// });

// // All creator-only features live under one guard
// Route::middleware(['auth', 'role:creator'])->group(function () {
//     Route::get('/creator/dashboard', [DashboardController::class, 'creatorDashboard'])->name('creator.dashboard');

//     // FR-2.1 — a "Create Subject" button on the dashboard posts here
//     Route::resource('subjects', SubjectController::class);
//     // → subjects.index, subjects.create, subjects.store, subjects.show, subjects.edit, subjects.update, subjects.destroy
// });

// Route::middleware(['auth', 'role:taker'])->group(function () {
//     Route::get('/taker/dashboard', [DashboardController::class, 'takerDashboard'])->name('taker.dashboard');

//     // FR-4.1 — "Join Subject" form posts here
//     Route::post('/enroll', [EnrollmentController::class, 'store'])->name('enroll.store');
// });
