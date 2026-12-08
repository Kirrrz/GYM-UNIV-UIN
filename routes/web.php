<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BmiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GymStoryController;
use App\Http\Controllers\GymVisitController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LostFoundReportController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PublicMemberController;
use App\Http\Controllers\PublicReportController;
use App\Http\Controllers\PublicStoryController;
use App\Http\Controllers\UserDashboardController;
use Illuminate\Support\Facades\Route;

// Route Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('auth.register.show');
    Route::post('/register', [AuthController::class, 'register'])->name('auth.register');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout')->middleware('auth');

Route::post('/public-members', [PublicMemberController::class, 'store'])->name('public.members.store');
Route::post('/public-reports', [PublicReportController::class, 'store'])->name('public.reports.store');
Route::post('/public-stories', [PublicStoryController::class, 'store'])->name('public.stories.store');
Route::post('/public-bmi', [BmiController::class, 'storeAjax'])->name('public.bmi.store');

Route::get('/payment/{member}', [MemberController::class, 'payment'])->name('public.payment');
Route::post('/payment/{member}/proof', [MemberController::class, 'uploadProof'])->name('public.payment.proof');
Route::get('/receipt/{member}', [MemberController::class, 'receipt'])->name('public.receipt');

Route::middleware('auth')->group(function () {
    Route::get('/user/dashboard', UserDashboardController::class)->name('user.dashboard');
});

// Route admin aplikasi gym kampus
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/members/{member}/payment', [MemberController::class, 'payment'])->name('members.payment');
    Route::get('/members/{member}/receipt', [MemberController::class, 'receipt'])->name('members.receipt');
    Route::patch('/members/{member}/verify', [MemberController::class, 'verifyPayment'])->name('members.verify');
    Route::resource('members', MemberController::class);
    Route::resource('gym-stories', GymStoryController::class)->parameters([
        'gym-stories' => 'gym_story',
    ]);
    Route::resource('lost-found', LostFoundReportController::class)->parameters([
        'lost-found' => 'lost_found_report',
    ]);
    Route::get('/visits', [GymVisitController::class, 'index'])->name('visits.index');
    Route::post('/visits', [GymVisitController::class, 'store'])->name('visits.store');
    Route::patch('/visits/{visit}/checkout', [GymVisitController::class, 'checkout'])->name('visits.checkout');
    Route::delete('/visits/{visit}', [GymVisitController::class, 'destroy'])->name('visits.destroy');
    Route::get('/bmi', [BmiController::class, 'index'])->name('bmi.index');
    Route::post('/bmi', [BmiController::class, 'calculate'])->name('bmi.calculate');
});

Route::get('/', LandingController::class)->name('landing');
