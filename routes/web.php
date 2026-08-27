<?php

use App\Http\Controllers\Admin\AlumniDirectoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TracerSurveyController;
use App\Http\Controllers\alumni\AlumniController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/unoathorized', function () {
    return view('error.unaotherized');
})->name('unaotherized');

Route::middleware(['auth', 'is_alumni'])->group(function () {
    Route::get('/', [AlumniController::class, 'index'])->name('/');
    Route::post('/update', [AlumniController::class, 'storeOrUpdate'])->name('alumni.update');
});

Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/alumni/index', [AlumniDirectoryController::class, 'index'])->name('admin.alumni.index');
    Route::get('/admin/tracer/survey', [TracerSurveyController::class, 'index'])->name('admin.tracer-surveys.index');
    Route::get('/admin/profile', function() {return view('admin.dashboard');})->name('admin.profile');
});

require __DIR__.'/auth.php';
