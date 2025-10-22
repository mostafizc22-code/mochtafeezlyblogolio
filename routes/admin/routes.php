<?php

use App\Http\Controllers\Admin\AdminLogin;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\Post\CategoryController;
use App\Http\Controllers\Admin\Post\PostController;
use App\Http\Controllers\Admin\Setting\SettingController;
use App\Http\Controllers\Admin\TranslationsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VideocategoryController;
use App\Http\Controllers\Admin\VideoController;
use Illuminate\Support\Facades\Route;

// Dynamic page route
// guest route
Route::middleware('is_LoggedIn')->group(function () {
    Route::get('/admin/login', [AdminLogin::class, 'index'])->name('page.index');
});

Route::middleware(['auth', 'verified', 'is_user'])->prefix('admin')->name('admin.')->group(function () {
    // Admin Dashboard
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    // User Management Routes
    Route::resource('users', UserController::class);
    Route::resource('pages', PageController::class);
    Route::resource('posts', PostController::class);
    Route::resource('posts/categories', CategoryController::class);
    Route::resource('messages', MessageController::class);
    Route::resource('translations', TranslationsController::class);
    Route::resource('portfolio', PortfolioController::class);

    Route::resource('videos', VideoController::class);
    Route::resource('videos/vcategories', VideocategoryController::class);

    Route::get('settings/header', [SettingController::class, 'header_setting'])->name('settings.header');
    Route::post('settings/header', [SettingController::class, 'header_setting_update'])->name('settings.header.update');
    Route::get('settings/hero', [SettingController::class, 'hero_setting'])->name('settings.hero');
    Route::post('settings/hero', [SettingController::class, 'hero_setting_update'])->name('settings.hero.update');
    Route::get('settings/social-media', [SettingController::class, 'social_media_link'])->name('settings.social_media');
    Route::post('settings/social-media', [SettingController::class, 'social_media_link_update'])->name('settings.social_media.update');
    // Other resource routes can be added here
    // Route::resource('comments', \App\Http\Controllers\Admin\CommentController::class);
    // Route::resource('tags', \App\Http\Controllers\Admin\TagController::class);

});
