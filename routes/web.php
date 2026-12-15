<?php

use App\Http\Controllers\auth\EmailVerificationController;
use App\Http\Controllers\auth\LoginController;
use App\Http\Controllers\auth\LogoutController;
use App\Http\Controllers\auth\RegisterUserController;
use App\Http\Controllers\CommentLikesController;
use App\Http\Controllers\CommentsController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PostLikesController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;

Route::get('/email/verify', [EmailVerificationController::class, 'notice'])
    ->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
    ->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
    ->middleware(['auth', 'throttle:6,1'])->name('verification.send');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/publicar', [PostController::class, 'store']);
    Route::post('/posts/{post}/like', [PostLikesController::class, 'store']);
    Route::post('/comments/{comment}/like', [CommentLikesController::class, 'store']);
    Route::get('/posts/{post}/comments', [CommentsController::class, 'index']);
    Route::post('/posts/{post}/comments', [CommentsController::class, 'store']);
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::get('/profile/edit', [ProfileController::class, 'edit']);
    Route::put('/profile/edit', [ProfileController::class, 'update']);
});

Route::get('/', [PostController::class, 'index']);

Route::post('/login', [LoginController::class, 'authenticate'])->name('login.post');
Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/register', [RegisterUserController::class, 'registerUser'])->name('register.post');
Route::get('/register', [RegisterUserController::class, 'create'])->name('register.view');
Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');
Route::get('/recovery-password', [LoginController::class, 'recoveryPassword']);
Route::get('/config', [SettingController::class, 'settings'])->name('config');
Route::get('/posts/{post}', [PostController::class, 'thread']);
