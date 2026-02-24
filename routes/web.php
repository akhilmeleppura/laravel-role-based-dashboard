<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\EntryController as AdminEntryController;
use App\Http\Controllers\Staff\EntryController as StaffEntryController;
use App\Http\Controllers\Client\EntryController as ClientEntryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Redirect Root URL to Login or Dashboard
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// 2. Dashboard Route (Handles redirection logic after login)
Route::get('/dashboard', function () {
    $user = auth()->user();
    
    if ($user->isAdmin()) {
        return redirect()->route('admin.entries.index');
    } elseif ($user->isStaff()) {
        return redirect()->route('staff.entries.index');
    } else {
        return redirect()->route('client.entries.index');
    }
})->middleware(['auth', 'verified'])->name('dashboard');

// 3. Profile Routes (Required by Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 4. Application Role Routes
Route::middleware(['auth'])->group(function () {
    
    // Admin Routes
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('entries', AdminEntryController::class);
    });

    // Staff Routes
    Route::middleware(['role:staff'])->prefix('staff')->name('staff.')->group(function () {
        Route::get('entries', [StaffEntryController::class, 'index'])->name('entries.index');
        Route::get('entries/{entry}/edit', [StaffEntryController::class, 'edit'])->name('entries.edit');
        Route::put('entries/{entry}', [StaffEntryController::class, 'update'])->name('entries.update');
    });

    // Client Routes
    Route::middleware(['role:client'])->prefix('client')->name('client.')->group(function () {
        Route::get('entries', [ClientEntryController::class, 'index'])->name('entries.index');
    });
});

// 5. Auth Routes (Login, Register, etc.)
require __DIR__.'/auth.php';