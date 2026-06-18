<?php

use App\Http\Controllers\AdminController;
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