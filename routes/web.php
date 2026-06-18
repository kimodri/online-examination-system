<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::group(['prefix' => 'admin'], function(){
    Route::get('/register', [AdminController::class, 'viewRegisterAdmin'])->name('admin.register');
    Route::post('/register', [AdminController::class, 'submitRegisterAdmin'])->name('admin.submitRegister');
    Route::get('/login', [AdminController::class, 'viewLoginAdmin'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'submitLoginAdmin'])->name('admin.submitLogin');
    
    Route::middleware(['auth'])->group(function(){
        Route::get('/management', [AdminController::class, 'viewManagement'])->name('admin.management');
    });
});