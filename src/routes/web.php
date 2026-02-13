<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClasseController;
use App\Http\Controllers\CompetenceController;
use App\Http\Controllers\SprintController;
use App\Http\Controllers\BriefController;
use App\Http\Controllers\StudentBriefController;
use App\Http\Controllers\StudentBriefSubmissionController;
use App\Http\Controllers\BriefSubmissionController;

Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::get('register', [AuthController::class, 'showRegister'])->name('register');
Route::post('register', [AuthController::class, 'register']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function() {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

   
    Route::get('classes', [ClasseController::class, 'index'])->name('classes.index');
    Route::get('classes/create', [ClasseController::class, 'create'])->name('classes.create');
    Route::post('classes', [ClasseController::class, 'store'])->name('classes.store');
    Route::get('classes/{classe}/edit', [ClasseController::class, 'edit'])
    ->name('classes.edit');

Route::put('classes/{classe}', [ClasseController::class, 'update'])
    ->name('classes.update');

Route::delete('classes/{classe}', [ClasseController::class, 'destroy'])
    ->name('classes.destroy');



  Route::get('competences', [CompetenceController::class, 'index'])
        ->name('competences.index');

    Route::get('competences/create', [CompetenceController::class, 'create'])
        ->name('competences.create');

    Route::post('competences', [CompetenceController::class, 'store'])
        ->name('competences.store');

    Route::get('competences/{competence}/edit', [CompetenceController::class, 'edit'])
        ->name('competences.edit');

    Route::put('competences/{competence}', [CompetenceController::class, 'update'])
        ->name('competences.update');

    Route::delete('competences/{competence}', [CompetenceController::class, 'destroy'])
        ->name('competences.destroy');


            Route::get('sprints', [SprintController::class, 'index'])->name('sprints.index');
    Route::get('sprints/create', [SprintController::class, 'create'])->name('sprints.create');
    Route::post('sprints', [SprintController::class, 'store'])->name('sprints.store');

    Route::get('sprints/{sprint}/edit', [SprintController::class, 'edit'])->name('sprints.edit');
    Route::put('sprints/{sprint}', [SprintController::class, 'update'])->name('sprints.update');
    Route::delete('sprints/{sprint}', [SprintController::class, 'destroy'])->name('sprints.destroy');

        



});
Route::resource('briefs', BriefController::class)->except(['show']);
Route::middleware(['auth'])->group(function () {
    Route::get('student/briefs', [StudentBriefController::class, 'index'])->name('student.briefs.index');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/student/briefs/{brief}', [StudentBriefController::class, 'show'])
        ->name('student.briefs.show');
     Route::post('/briefs/{brief}/submit', [StudentBriefSubmissionController::class, 'store'])
        ->name('briefs.submit');
});

Route::middleware('auth')->prefix('student')->name('student.')->group(function () {

    Route::get('/briefs', [StudentBriefController::class, 'index'])
        ->name('briefs.index');

    Route::get('/briefs/{brief}', [StudentBriefController::class, 'show'])
        ->name('briefs.show');

    // ✅ THIS IS THE IMPORTANT ONE
    Route::post('/briefs/{brief}/submit', [StudentBriefSubmissionController::class, 'store'])
        ->name('briefs.submit');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/briefs/submissions', [BriefController::class, 'submissions'])
        ->name('briefs.submissions');
});



Route::middleware(['auth'])->group(function () {

    Route::get('/briefs/submissions',
        [BriefSubmissionController::class, 'index']
    )->name('briefs.submissions');

    Route::get('/briefs/submissions/{submission}/grade',
        [BriefSubmissionController::class, 'gradeSubmission']
    )->name('briefs.submissions.grade');

    Route::post('/briefs/submissions/{submission}/grade',
        [BriefSubmissionController::class, 'updateGrades']
    )->name('briefs.submissions.update');
});

