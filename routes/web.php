<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DomainController;
use App\Http\Controllers\ConceptController;
use App\Http\Controllers\GeneratedQuestionController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::resource('domains', DomainController::class)->middleware(['auth', 'verified']);

Route::get('domains/{domain}/concepts/archived', [ConceptController::class, 'archived'])->name('domains.concepts.archived');
Route::patch('domains/{domain}/concepts/{concept}/restore', [ConceptController::class, 'restore'])->name('domains.concepts.restore');
Route::patch('domains/{domain}/concepts/{concept}/status', [ConceptController::class, 'updateStatus'])->name('domains.concepts.status');
Route::resource('domains.concepts', ConceptController::class)->middleware(['auth', 'verified']);

Route::post('domains/{domain}/concepts/{concept}/questions/generate', [GeneratedQuestionController::class, 'generate'])->name('questions.generate');
Route::delete('questions/{generation}', [GeneratedQuestionController::class, 'destroy'])->name('questions.destroy');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
