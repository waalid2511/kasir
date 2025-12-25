<?php

use App\Http\Controllers\PklController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Semua route butuh auth & verified
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [PklController::class, 'dashboard'])->name('dashboard');

    // Profile save
    Route::post('/profile', [PklController::class, 'saveProfile'])->name('profile.save');

    // ===== Advisor Routes =====
    Route::get('/advisor', [PklController::class, 'advisor'])->name('advisor.form');
    Route::post('/advisor', [PklController::class, 'selectAdvisor'])->name('advisor.select');
    // ==========================

    // Proposal Routes
    Route::get('/proposal', [PklController::class, 'proposal'])->name('proposal.form');
    Route::post('/proposal', [PklController::class, 'uploadProposal'])->name('proposal.upload');
});

// Profile edit/update/delete
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
