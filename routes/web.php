<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TicketController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SupportController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('home', ['stores' => \App\Models\Store::orderBy('name')->get()]));

// Customer-facing
Route::get('/s/{store}/support', [SupportController::class, 'create'])->name('support.create');
Route::post('/s/{store}/support', [SupportController::class, 'store'])->name('support.store');
Route::get('/t/{ticket}', [SupportController::class, 'show'])->name('support.show');

// Store staff
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.tickets.index'));
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::post('/tickets/{ticket}/assign', [TicketController::class, 'assign'])->name('tickets.assign');
    Route::post('/tickets/{ticket}/comment', [TicketController::class, 'comment'])->name('tickets.comment');
    Route::post('/tickets/{ticket}/solve', [TicketController::class, 'solve'])->name('tickets.solve');
    Route::post('/tickets/{ticket}/reopen', [TicketController::class, 'reopen'])->name('tickets.reopen');
});
