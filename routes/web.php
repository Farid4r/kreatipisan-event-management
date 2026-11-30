<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Client\BookingController;
use App\Http\Controllers\CrewScheduleController;
use App\Http\Controllers\CrewTaskController;
use App\Http\Controllers\DocumentationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Management\ClientController;
use App\Http\Controllers\Management\CrewController;
use App\Http\Controllers\Management\EventAssignmentController;
use App\Http\Controllers\Management\EventController;
use App\Http\Controllers\Management\PaymentRecordController;
use App\Http\Controllers\Management\ReportController;
use App\Http\Controllers\Management\ServiceController;
use App\Http\Controllers\Management\TaskController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\ServiceCatalogController;
use App\Http\Controllers\ScheduleController;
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
        Route::get("/dashboard/{$role}", [DashboardController::class, 'show'])
            ->middleware("role:{$role}")
            ->defaults('role', $role)
            ->name("dashboard.{$role}");
    }
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/calendar', [ScheduleController::class, 'calendar'])->middleware('permission:view schedules|view own schedules|view assigned schedules')->name('calendar.index');
    Route::get('/calendar/events/{event}', [ScheduleController::class, 'show'])->middleware('permission:view schedules|view own schedules|view assigned schedules')->name('calendar.events.show');
    Route::get('/crew/schedule', [CrewScheduleController::class, 'index'])->middleware(['role:crew', 'permission:view assigned events'])->name('crew.schedule.index');
    Route::get('/crew/tasks', [CrewTaskController::class, 'index'])->middleware(['role:crew', 'permission:view own tasks'])->name('crew.tasks.index');
    Route::patch('/crew/tasks/{task}', [CrewTaskController::class, 'update'])->middleware(['role:crew', 'permission:update own tasks'])->name('crew.tasks.update');
    Route::get('/crew/events/{event}/documentations/create', [DocumentationController::class, 'crewIndex'])->middleware(['role:crew', 'permission:upload documentations'])->name('crew.documentations.create');
    Route::post('/crew/events/{event}/documentations', [DocumentationController::class, 'storeCrew'])->middleware(['role:crew', 'permission:upload documentations'])->name('crew.documentations.store');
    Route::get('/documentations/{documentation}/file', [DocumentationController::class, 'file'])->name('documentations.file');

    Route::middleware(['role:client', 'permission:create bookings'])->group(function () {
        Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
        Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    });
    Route::middleware(['role:client', 'permission:view own bookings'])->group(function () {
        Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{event}', [BookingController::class, 'show'])->whereNumber('event')->name('bookings.show');
    });

    Route::middleware('permission:create services')->group(fn () => Route::resource('manage/services', ServiceController::class)->only(['create', 'store'])->names('manage.services'));
    Route::middleware('permission:edit services')->group(fn () => Route::resource('manage/services', ServiceController::class)->only(['edit', 'update'])->names('manage.services'));
    Route::middleware('permission:delete services')->group(fn () => Route::resource('manage/services', ServiceController::class)->only('destroy')->names('manage.services'));
    Route::middleware('permission:create clients')->group(fn () => Route::resource('manage/clients', ClientController::class)->only(['create', 'store'])->names('manage.clients'));
    Route::middleware('permission:edit clients')->group(fn () => Route::resource('manage/clients', ClientController::class)->only(['edit', 'update'])->names('manage.clients'));
    Route::middleware('permission:delete clients')->group(fn () => Route::resource('manage/clients', ClientController::class)->only('destroy')->names('manage.clients'));
    Route::middleware('permission:view managed services')->group(fn () => Route::resource('manage/services', ServiceController::class)->only(['index', 'show'])->names('manage.services'));
    Route::middleware('permission:view clients')->group(fn () => Route::resource('manage/clients', ClientController::class)->only(['index', 'show'])->names('manage.clients'));
    Route::middleware('permission:create crew')->group(fn () => Route::resource('manage/crew', CrewController::class)->only(['create', 'store'])->names('manage.crew'));
    Route::middleware('permission:edit crew')->group(fn () => Route::resource('manage/crew', CrewController::class)->only(['edit', 'update'])->names('manage.crew'));
    Route::middleware('permission:delete crew')->group(fn () => Route::resource('manage/crew', CrewController::class)->only('destroy')->names('manage.crew'));
    Route::middleware('permission:view crew')->group(fn () => Route::resource('manage/crew', CrewController::class)->only(['index', 'show'])->names('manage.crew'));

    Route::get('/manage/bookings', [EventController::class, 'bookings'])->middleware('permission:view bookings')->name('manage.bookings.index');
    Route::get('/manage/bookings/{event}', [EventController::class, 'booking'])->middleware('permission:view bookings')->name('manage.bookings.show');
    Route::post('/manage/bookings/{event}/confirm', [EventController::class, 'confirm'])->middleware('permission:confirm bookings')->name('manage.bookings.confirm');
    Route::post('/manage/bookings/{event}/reject', [EventController::class, 'reject'])->middleware('permission:reject bookings')->name('manage.bookings.reject');

    Route::get('/manage/events/create', [EventController::class, 'create'])->middleware('permission:create events')->name('manage.events.create');
    Route::post('/manage/events', [EventController::class, 'store'])->middleware('permission:create events')->name('manage.events.store');
    Route::get('/manage/events', [EventController::class, 'index'])->middleware('permission:view events')->name('manage.events.index');
    Route::get('/manage/events/{event}', [EventController::class, 'show'])->middleware('permission:view events')->name('manage.events.show');
    Route::post('/manage/events/{event}/documentations', [DocumentationController::class, 'storeOrganizer'])->middleware('permission:upload documentations')->name('manage.events.documentations.store');
    Route::delete('/manage/events/{event}/documentations/{documentation}', [DocumentationController::class, 'destroy'])->middleware('permission:delete documentations')->name('manage.events.documentations.destroy');
    Route::get('/manage/payments', [PaymentRecordController::class, 'index'])->middleware('permission:view payments')->name('manage.payments.index');
    Route::get('/manage/reports', [ReportController::class, 'index'])->middleware('permission:view reports')->name('manage.reports.index');
    Route::post('/manage/events/{event}/payments', [PaymentRecordController::class, 'store'])->middleware('permission:create payments')->name('manage.events.payments.store');
    Route::put('/manage/events/{event}/payments/{payment}', [PaymentRecordController::class, 'update'])->middleware('permission:edit payments')->name('manage.events.payments.update');
    Route::patch('/manage/events/{event}/payments/{payment}/verify', [PaymentRecordController::class, 'verify'])->middleware('permission:verify payments')->name('manage.events.payments.verify');
    Route::patch('/manage/events/{event}/payments/{payment}/reject', [PaymentRecordController::class, 'reject'])->middleware('permission:reject payments')->name('manage.events.payments.reject');
    Route::get('/manage/tasks', [TaskController::class, 'index'])->middleware('permission:view tasks')->name('manage.tasks.index');
    Route::post('/manage/events/{event}/assignments/{assignment}/tasks', [TaskController::class, 'store'])->middleware('permission:create tasks')->name('manage.events.assignments.tasks.store');
    Route::put('/manage/events/{event}/assignments/{assignment}/tasks/{task}', [TaskController::class, 'update'])->middleware('permission:edit tasks')->name('manage.events.assignments.tasks.update');
    Route::delete('/manage/events/{event}/assignments/{assignment}/tasks/{task}', [TaskController::class, 'destroy'])->middleware('permission:delete tasks')->name('manage.events.assignments.tasks.destroy');
    Route::get('/manage/events/{event}/edit', [EventController::class, 'edit'])->middleware('permission:edit events')->name('manage.events.edit');
    Route::put('/manage/events/{event}', [EventController::class, 'update'])->middleware('permission:edit events')->name('manage.events.update');
    Route::patch('/manage/events/{event}/status', [EventController::class, 'transition'])->middleware('permission:edit events')->name('manage.events.status');
    Route::delete('/manage/events/{event}', [EventController::class, 'destroy'])->middleware('permission:delete events')->name('manage.events.destroy');
    Route::post('/manage/events/{event}/schedules', [ScheduleController::class, 'store'])->middleware('permission:create schedules')->name('manage.events.schedules.store');
    Route::put('/manage/events/{event}/schedules/{schedule}', [ScheduleController::class, 'update'])->middleware('permission:edit schedules')->name('manage.events.schedules.update');
    Route::delete('/manage/events/{event}/schedules/{schedule}', [ScheduleController::class, 'destroy'])->middleware('permission:delete schedules')->name('manage.events.schedules.destroy');
    Route::post('/manage/events/{event}/assignments', [EventAssignmentController::class, 'store'])->middleware('permission:assign crew')->name('manage.events.assignments.store');
    Route::patch('/manage/events/{event}/assignments/{assignment}', [EventAssignmentController::class, 'update'])->middleware('permission:assign crew')->name('manage.events.assignments.update');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
