<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\RegistrationAdminController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RegistrationController::class, 'create'])->name('home');
Route::post('/register', [RegistrationController::class, 'store'])->name('register.store');

/* Admin auth */
Route::prefix('admin')->group(function () {
    // login/logout without middleware
    Route::get('login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('login', [AdminAuthController::class, 'login'])->name('admin.login.post');
    Route::post('logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    // protected admin routes using middleware class directly
    Route::middleware(\App\Http\Middleware\AdminAuth::class)->group(function () {
        Route::get('dashboard', [RegistrationAdminController::class, 'index'])->name('admin.dashboard');
        Route::get('registrations', [RegistrationAdminController::class, 'index'])->name('admin.registrations.index');
        Route::get('registrations/{registration}/edit', [RegistrationAdminController::class, 'edit'])->name('admin.registrations.edit');
        Route::put('registrations/{registration}', [RegistrationAdminController::class, 'update'])->name('admin.registrations.update');
        Route::delete('registrations/{registration}', [RegistrationAdminController::class, 'destroy'])->name('admin.registrations.destroy');

        // notification emails management
        Route::get('notification-emails', [\App\Http\Controllers\Admin\NotificationEmailController::class, 'index'])->name('admin.notification_emails.index');
        Route::get('notification-emails/create', [\App\Http\Controllers\Admin\NotificationEmailController::class, 'create'])->name('admin.notification_emails.create');
        Route::post('notification-emails', [\App\Http\Controllers\Admin\NotificationEmailController::class, 'store'])->name('admin.notification_emails.store');
        Route::get('notification-emails/{notification_email}/edit', [\App\Http\Controllers\Admin\NotificationEmailController::class, 'edit'])->name('admin.notification_emails.edit');
        Route::put('notification-emails/{notification_email}', [\App\Http\Controllers\Admin\NotificationEmailController::class, 'update'])->name('admin.notification_emails.update');
        Route::delete('notification-emails/{notification_email}', [\App\Http\Controllers\Admin\NotificationEmailController::class, 'destroy'])->name('admin.notification_emails.destroy');
    });
});
