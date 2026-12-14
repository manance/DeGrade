<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\GradeController;

// Sākumlapa: pārsūta pēc lomas
Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }
    return auth()->user()->is_student
        ? redirect()->route('my-grades')
        : redirect()->route('groups.index');
});

// Viesiem
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store']);

    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    // Skolēns
    Route::get('/my-grades', [StudentController::class, 'me'])
        ->middleware('can:student')
        ->name('my-grades');

    // Skolotājs
    Route::middleware('can:teacher')->group(function () {
        Route::resource('groups', GroupController::class)->only(['index', 'store', 'show', 'destroy']);
        Route::resource('subjects', SubjectController::class)->only(['index', 'store', 'destroy']);
        Route::resource('grades', GradeController::class)->only(['store', 'edit', 'update', 'destroy']);
        Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');
    });
});
