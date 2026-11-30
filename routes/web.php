<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Management\ClientController;
use App\Http\Controllers\Management\ServiceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\ServiceCatalogController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [ServiceCatalogController::class, 'home'])->name('home');
Route::get('/services', [ServiceCatalogController::class, 'index'])->name('services.index');
Route::get('/services/{service:slug}', [ServiceCatalogController::class, 'show'])->name('services.show');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('throttle:5,1')->name('register.store');
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $role = Auth::user()->getRoleNames()->first();
        abort_unless(in_array($role, ['admin', 'organizer', 'crew', 'client'], true), 403);

        return redirect()->route("dashboard.{$role}");
    })->name('dashboard');
    foreach (['admin', 'organizer', 'crew', 'client'] as $role) {
        Route::view("/dashboard/{$role}", 'dashboard.index', compact('role'))
            ->middleware("role:{$role}")
            ->name("dashboard.{$role}");
    }
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::middleware('permission:create services')->group(fn () => Route::resource('manage/services', ServiceController::class)->only(['create', 'store'])->names('manage.services'));
    Route::middleware('permission:edit services')->group(fn () => Route::resource('manage/services', ServiceController::class)->only(['edit', 'update'])->names('manage.services'));
    Route::middleware('permission:delete services')->group(fn () => Route::resource('manage/services', ServiceController::class)->only('destroy')->names('manage.services'));
    Route::middleware('permission:create clients')->group(fn () => Route::resource('manage/clients', ClientController::class)->only(['create', 'store'])->names('manage.clients'));
    Route::middleware('permission:edit clients')->group(fn () => Route::resource('manage/clients', ClientController::class)->only(['edit', 'update'])->names('manage.clients'));
    Route::middleware('permission:delete clients')->group(fn () => Route::resource('manage/clients', ClientController::class)->only('destroy')->names('manage.clients'));
    Route::middleware('permission:view managed services')->group(fn () => Route::resource('manage/services', ServiceController::class)->only(['index', 'show'])->names('manage.services'));
    Route::middleware('permission:view clients')->group(fn () => Route::resource('manage/clients', ClientController::class)->only(['index', 'show'])->names('manage.clients'));
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
