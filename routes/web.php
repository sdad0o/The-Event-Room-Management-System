<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Manager\DashboardController as ManagerDashboard;
use App\Http\Controllers\Manager\ReservationManagementController;
use App\Http\Controllers\User\DashboardController as UserDashboard;
use App\Http\Controllers\User\ReservationController as UserReservation;
use App\Http\Controllers\Employee\ScheduleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        if ($user->hasRole('Admin')) return redirect('/admin/dashboard');
        if ($user->hasRole('Manager')) return redirect('/manager/dashboard');
        if ($user->hasRole('Employee')) return redirect('/employee/schedule');
        if ($user->hasRole('User')) return redirect('/user/dashboard');
    }
    return view('welcome');
})->name('home');

// Dashboard route - redirects to role-specific dashboard
Route::get('/dashboard', function () {
    if (auth()->check()) {
        $user = auth()->user();
        if ($user->hasRole('Admin')) return redirect('/admin/dashboard');
        if ($user->hasRole('Manager')) return redirect('/manager/dashboard');
        if ($user->hasRole('Employee')) return redirect('/employee/schedule');
        if ($user->hasRole('User')) return redirect('/user/dashboard');
    }
    return redirect('/login');
})->middleware('auth')->name('dashboard');

require __DIR__.'/auth.php';

// Admin Routes
Route::middleware(['auth', 'role:Admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    Route::resource('rooms', RoomController::class)->except(['show']);
    Route::resource('users', UserController::class)->except(['show']);
});

// Manager Routes
Route::middleware(['auth', 'role:Manager'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/dashboard', [ManagerDashboard::class, 'index'])->name('dashboard');
    Route::get('/reservations/pending', [ReservationManagementController::class, 'pending'])->name('reservations.pending');
    Route::get('/reservations/approved', [ReservationManagementController::class, 'approved'])->name('reservations.approved');
    Route::post('/reservations/{reservation}/approve', [ReservationManagementController::class, 'approve'])->name('reservations.approve');
    Route::post('/reservations/{reservation}/decline', [ReservationManagementController::class, 'decline'])->name('reservations.decline');
    Route::post('/reservations/{reservation}/assign-employee', [ReservationManagementController::class, 'assignEmployee'])->name('reservations.assign-employee');
    Route::get('/schedule', [ReservationManagementController::class, 'schedule'])->name('schedule');
});

// User Routes
Route::middleware(['auth', 'role:User'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboard::class, 'index'])->name('dashboard');
    Route::resource('reservations', UserReservation::class)->except(['show', 'edit', 'update']);
    Route::post('/reservations/check-availability', [UserReservation::class, 'checkAvailability'])->name('reservations.check-availability');
});

// Employee Routes
Route::middleware(['auth', 'role:Employee'])->prefix('employee')->name('employee.')->group(function () {
    Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule');
});

// Profile Routes (accessible by all authenticated users)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
