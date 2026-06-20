<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\QuestionController;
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
        // NOTE: keep '/create' above '/{subject}' so it isn't captured as an id.
        Route::group(['prefix' => 'subjects'], function () {
            Route::get('/create', [SubjectController::class, 'viewCreateSubject'])->name('subject.viewCreateSubject');
            Route::post('/', [SubjectController::class, 'submitCreateSubject'])->name('subject.submitCreateSubject');
            Route::get('/{subject}', [SubjectController::class, 'viewSubject'])->name('subject.viewSubject');
        });

        // FR-2.2 — Question bank
        Route::get('/subjects/{subject}/questions/create', [QuestionController::class, 'viewCreateQuestion'])->name('question.viewCreateQuestion');
        Route::post('/subjects/{subject}/questions', [QuestionController::class, 'submitCreateQuestion'])->name('question.submitCreateQuestion');
        Route::get('/questions/{question}/edit', [QuestionController::class, 'viewEditQuestion'])->name('question.viewEditQuestion');
        Route::post('/questions/{question}', [QuestionController::class, 'submitEditQuestion'])->name('question.submitEditQuestion');
        Route::post('/questions/{question}/delete', [QuestionController::class, 'submitDeleteQuestion'])->name('question.submitDeleteQuestion');

        // FR-2.3 — Exams
        Route::get('/subjects/{subject}/exams/create', [ExamController::class, 'viewCreateExam'])->name('exam.viewCreateExam');
        Route::post('/subjects/{subject}/exams', [ExamController::class, 'submitCreateExam'])->name('exam.submitCreateExam');
        Route::get('/exams/{exam}/preview', [ExamController::class, 'viewPreviewExam'])->name('exam.viewPreviewExam');
        Route::get('/exams/{exam}/results', [ExamController::class, 'viewExamResults'])->name('exam.viewExamResults');
    });
});
