<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');



Route::middleware(['auth', 'role:Admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function() {
        return "Welcome to Admin Panel! (Full CRUD Permissions)";
    })->name('admin.dashboard');
});

// 2. Manager Panel එක (Manager සහ Admin දෙන්නටම පුළුවන්)
Route::middleware(['auth', 'role:Admin|Manager'])->prefix('manager')->group(function () {
    Route::get('/dashboard', function() {
        return "Welcome to Manager Panel! (Read & Update Only)";
    })->name('manager.dashboard');
});

// 3. Employee Panel එක (ඕනෑම Role එකකට පුළුවන්)
Route::middleware(['auth', 'role:Admin|Manager|Employee'])->prefix('employee')->group(function () {
    Route::get('/dashboard', function() {
        return "Welcome to Employee Panel! (Read Only)";
    })->name('employee.dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
