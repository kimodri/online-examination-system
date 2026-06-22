<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\SubjectController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Landing page route
Route::get('/', function () {
    return view('welcome');
});

// Public static pages
Route::get('/help-center', [PageController::class, 'helpCenter'])->name('help.center');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');

// Routes for registration
Route::group(['prefix' => 'register'], function() {
    Route::get('/', [RegistrationController::class, 'viewRegistration'])->name('registration.viewRegistration');
    Route::post('/', [RegistrationController::class, 'submitRegistration'])->name('registration.submitRegistration');
});

// Routes for Login
Route::get('/signin', [LoginController::class, 'viewLogin'])->name('login');
Route::group(['prefix' => 'login'], function(){
    Route::get('/', [LoginController::class, 'viewLogin'])->name('login.viewLogin');
    Route::post('/', [LoginController::class, 'submitLogin'])->name('login.submitLogin');
});

// Route for role selection
Route::get('/choose-role', function () {
    return view('roleselection', ['authedMode' => Auth::check()]);
})->name('role.selection');

Route::post('/choose-role', function (Request $request) {
    $validated = $request->validate([
        'role' => 'required|in:creator,taker',
    ]);

    DB::table('users')
        ->where('id', Auth::id())
        ->update([
            'role' => $validated['role'],
            'updated_at' => now(),
        ]);

    return match ($validated['role']) {
        'creator' => redirect()->route('creator.dashboard'),
        'taker'   => redirect()->route('taker.dashboard'),
    };
})->name('role.choose')->middleware('auth');

// Authenticated routes
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Profile & Settings (shared, role-dispatched)
    Route::get('/profile', [PageController::class, 'profile'])->name('profile.view');
    Route::get('/settings', [PageController::class, 'settings'])->name('settings.view');
    Route::post('/settings', [PageController::class, 'updateSettings'])->name('settings.update');

    // Portal Help Center
    Route::get('/portal/help-center', [PageController::class, 'portalHelpCenter'])->name('help.center.portal');

    // Taker-only features
    Route::middleware('role:taker')->group(function () {
        Route::get('/taker/dashboard', [DashboardController::class, 'takerDashboard'])->name('taker.dashboard');
        
        Route::get('/classes', [SubjectController::class, 'takerIndex'])->name('taker.subjects.index');
        Route::get('/classes/{subject}', [SubjectController::class, 'takerShow'])->name('taker.subjects.show');
        Route::post('/classes/join', [SubjectController::class, 'takerJoin'])->name('taker.subjects.join');
        
        Route::get('/my-exams', [ExamController::class, 'takerIndex'])->name('taker.exams.index');
        Route::get('/my-exams/{exam}/instructions', [ExamController::class, 'takerInstructions'])->name('taker.exams.instructions');
        Route::post('/my-exams/{exam}/start', [ExamController::class, 'takerStart'])->name('taker.exams.start');
        Route::get('/my-exams/attempts/{attempt}/live', [ExamController::class, 'takerLive'])->name('taker.exams.live');
        Route::post('/my-exams/attempts/{attempt}/save-answer', [ExamController::class, 'saveAnswer'])->name('taker.exams.saveAnswer');
        Route::post('/my-exams/attempts/{attempt}/submit', [ExamController::class, 'takerSubmit'])->name('taker.exams.submit');
        Route::get('/my-exams/attempts/{attempt}/result', [ExamController::class, 'takerResult'])->name('taker.exams.result');
        Route::get('/my-exams/attempts/{attempt}/review', [ExamController::class, 'takerReview'])->name('taker.exams.review');
        
        Route::get('/performance', [DashboardController::class, 'takerPerformance'])->name('taker.performance');
        Route::get('/performance/export', [DashboardController::class, 'takerPerformanceExport'])->name('taker.performance.export');
    });

    // Creator-only features
    Route::middleware('role:creator')->group(function () {
        Route::get('/creator/dashboard', [DashboardController::class, 'creatorDashboard'])->name('creator.dashboard');
        Route::get('/creator/dashboard/export', [DashboardController::class, 'creatorDashboardExport'])->name('creator.dashboard.export');

        // FIX: register the course list route explicitly so the sidebar link resolves correctly.
        Route::get('/subjects', [SubjectController::class, 'viewAllSubjects'])->name('subject.viewAllSubjects');
        Route::get('/subjects/create', [SubjectController::class, 'viewCreateSubject'])->name('subject.viewCreateSubject');
        Route::post('/subjects', [SubjectController::class, 'submitCreateSubject'])->name('subject.submitCreateSubject');
        Route::post('/subjects/batch-delete', [SubjectController::class, 'submitBatchDeleteSubjects'])->name('subject.submitBatchDeleteSubjects');
        Route::get('/subjects/{subject}', [SubjectController::class, 'viewSubject'])->name('subject.viewSubject');
        Route::get('/subjects/{subject}/edit', [SubjectController::class, 'viewEditSubject'])->name('subject.viewEditSubject');
        Route::post('/subjects/{subject}/edit', [SubjectController::class, 'submitEditSubject'])->name('subject.submitEditSubject');

        // FR-2.2 — Question bank
        Route::get('/subjects/{subject}/questions/create', [QuestionController::class, 'viewCreateQuestion'])->name('question.viewCreateQuestion');
        Route::get('/subjects/{subject}/questions', [QuestionController::class, 'viewQuestionBank'])->name('question.viewQuestionBank');
        Route::post('/subjects/{subject}/questions', [QuestionController::class, 'submitCreateQuestion'])->name('question.submitCreateQuestion');
        Route::get('/questions/{question}/edit', [QuestionController::class, 'viewEditQuestion'])->name('question.viewEditQuestion');
        Route::post('/questions/{question}', [QuestionController::class, 'submitEditQuestion'])->name('question.submitEditQuestion');
        Route::post('/questions/{question}/delete', [QuestionController::class, 'submitDeleteQuestion'])->name('question.submitDeleteQuestion');

        // FR-2.3 — Exams
        // FIX: register the all-exams route used by the sidebar so the link resolves correctly.
        Route::get('/exams', [ExamController::class, 'viewAllExams'])->name('exam.viewAllExams');
        Route::get('/subjects/{subject}/exams/create', [ExamController::class, 'viewCreateExam'])->name('exam.viewCreateExam');
        Route::get('/exams/{exam}/edit', [ExamController::class, 'viewEditExam'])->name('exam.viewEditExam');
        Route::post('/subjects/{subject}/exams', [ExamController::class, 'submitCreateExam'])->name('exam.submitCreateExam');
        Route::post('/exams/{exam}', [ExamController::class, 'submitEditExam'])->name('exam.submitEditExam');
        Route::post('/exams/{exam}/delete', [ExamController::class, 'submitDeleteExam'])->name('exam.submitDeleteExam');
        Route::get('/exams/{exam}/preview', [ExamController::class, 'viewPreviewExam'])->name('exam.viewPreviewExam');
        Route::get('/exams/{exam}/results', [ExamController::class, 'viewExamResults'])->name('exam.viewExamResults');
        Route::get('/exams/attempts/{attempt}/review', [ExamController::class, 'creatorReview'])->name('exam.attempts.review');
        Route::get('/exams/{exam}/results/export', [ExamController::class, 'exportExamResults'])->name('exam.results.export');

        // FR-2.4 — Enrolled students
        Route::match(['get', 'post'], '/subjects/{subject}/students', [SubjectController::class, 'viewEnrolledStudents'])->name('subject.viewEnrolledStudents');
        Route::get('/subjects/{subject}/students/export', [SubjectController::class, 'exportEnrolledStudents'])->name('subject.students.export');
        Route::post('/subjects/{subject}/students/{student}/delete', [SubjectController::class, 'deleteStudent'])->name('subject.deleteStudent');
    });
});