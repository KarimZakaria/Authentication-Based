<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\Auth\{
    RegisterController,
    LoginController,
    LogoutController,
    ProfileController,
    ResetPasswordController,
    ForgotPasswordController
};

Route::prefix('auth')->name('auth.')->group(function () {
    Route::post('register', [RegisterController::class, 'register'])->name('register');
    Route::post('login', [LoginController::class, 'login'])->name('login');

    Route::post('forgot-password', ForgotPasswordController::class)->name('forgot_password');
    Route::post('reset-password', ResetPasswordController::class)->name('reset_password');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('profile', [ProfileController::class, 'profile'])->name('profile');
        Route::post('update-profile', [ProfileController::class, 'update_profile'])->name('update_profile');
        Route::post('delete-account', [ProfileController::class, 'delete_account'])->name('delete_account');
        Route::post('change-password', [ProfileController::class, 'change_password'])->name('change_password');
        Route::post('logout', [LogoutController::class, 'logout'])->name('logout');
        Route::get('notifications', [ProfileController::class, 'notifications'])->name('notifications');
        Route::post('notifications/mark-as-read/{id}', [ProfileController::class, 'markNotificationsAsRead'])->name('notifications.mark_as_read');
        Route::post('notifications/mark-all-as-read', [ProfileController::class, 'markAllNotificationsAsRead'])->name('notifications.mark_all_as_read');
    });
});
