<?php

use App\Http\Controllers\GraduateController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [GraduateController::class, 'index'])->name('dashboard');
    Route::get('/graduates/import', [GraduateController::class, 'createImport'])->name('graduates.import.create');
    Route::post('/graduates/import', [GraduateController::class, 'import'])->name('graduates.import');
    Route::get('/graduates/grupo/{grupo}', [GraduateController::class, 'showGroup'])->name('graduates.group');
    Route::put('/graduates/{graduate}', [GraduateController::class, 'update'])->name('graduates.update');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/invitacion-general', [InvitationController::class, 'general'])->name('invitation.general');
Route::get('/invitacion/{graduate}', [InvitationController::class, 'show'])->name('invitation.show');
Route::post('/invitacion/{graduate}/confirmar', [InvitationController::class, 'confirm'])->name('invitation.confirm');
Route::post('/invitacion/{graduate}/rechazar', [InvitationController::class, 'decline'])->name('invitation.decline');

require __DIR__ . '/auth.php';