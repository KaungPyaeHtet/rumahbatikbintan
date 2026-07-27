<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');
Route::get('/admin/forgot-password', [AdminController::class, 'showForgotPasswordForm'])->name('admin.forgot');
Route::post('/admin/forgot-password', [AdminController::class, 'sendResetPasswordLink'])->name('admin.forgot.submit');
Route::get('/admin/reset-password', [AdminController::class, 'showResetPasswordForm'])->name('admin.reset');
Route::post('/admin/reset-password', [AdminController::class, 'processResetPassword'])->name('admin.reset.submit');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
Route::post('/admin/security', [AdminController::class, 'updateSecurity'])->name('admin.security.update');
Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');

// Healthcheck endpoint to keep Supabase PostgreSQL database active 24/7
Route::get('/ping', function () {
    try {
        \Illuminate\Support\Facades\DB::connection()->getPdo();
        return response()->json([
            'status' => 'online',
            'database' => 'connected',
            'timestamp' => now()->toIso8601String()
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
});

