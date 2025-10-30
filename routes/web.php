<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

/*
|--------------------------------------------------------------------------
| Auth routes
|--------------------------------------------------------------------------
*/
Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');

Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Dashboards redirector
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $user = Auth::user();

    return match ($user?->role) {
        'ADMIN'    => redirect()->route('admin.dashboard'),
        'EMPLOYEE' => redirect()->route('employee.dashboard'),
        'WORKER'   => redirect()->route('worker.dashboard'),
        default    => redirect()->route('login'),
    };
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| Home -> redirect based on auth & role
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (Auth::check()) {
        return match (Auth::user()->role) {
            'ADMIN'    => redirect()->route('admin.dashboard'),
            'EMPLOYEE' => redirect()->route('employee.dashboard'),
            'WORKER'   => redirect()->route('worker.dashboard'),
            default    => redirect()->route('login'),
        };
    }
    return redirect()->route('login');
})->name('home');

/*
|--------------------------------------------------------------------------
| Admin / Employee / Worker dashboards
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:ADMIN'])
    ->get('/admin/dashboard', fn () => view('Admin.dashboard'))
    ->name('admin.dashboard');

Route::middleware(['auth', 'role:EMPLOYEE'])
    ->get('/employee/dashboard', fn () => view('Employee.dashboard'))
    ->name('employee.dashboard');

/*
|--------------------------------------------------------------------------
| WORKER area (Volunteer-facing)
| All worker pages start with /worker/...
|--------------------------------------------------------------------------
*/

// ...
Route::middleware(['auth', 'role:WORKER'])
    ->prefix('worker')
    ->name('worker.')
    ->group(function () {

        Route::view('/dashboard', 'worker.dashboard')->name('dashboard');
        Route::view('/events/discover', 'worker.event-discovery')->name('events.discover');
        Route::view('/my-reservations', 'worker.my-reservations')->name('reservations');
        Route::view('/post-event-submission', 'worker.post-event-submission')->name('submissions');

        Route::view('/profile', 'worker.profile')->name('profile');
        Route::view('/announcements', 'worker.announcements')->name('announcements');
        Route::view('/messages', 'worker.messages')->name('messages');
        Route::view('/settings', 'worker.settings')->name('settings');
    });
