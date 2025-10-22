<?php

use App\Http\Controllers\Frontpage\PortfolioController;
use App\Http\Controllers\Frontpage\Post\PostController;
use App\Http\Controllers\Frontpage\VideosController;
use App\Http\Controllers\LanguageController;
use Illuminate\Support\Facades\Route;

// Static pages routes
Route::get('/', [\App\Http\Controllers\Frontpage\StaticpageController::class, 'welcome'])->name('frontpage.welcome');
Route::get('/about', [\App\Http\Controllers\Frontpage\StaticpageController::class, 'about'])->name('about');
Route::get('/contact', [\App\Http\Controllers\Frontpage\StaticpageController::class, 'contact'])->name('contact');
Route::get('/services', [\App\Http\Controllers\Frontpage\StaticpageController::class, 'service'])->name('services');
Route::get('/domain', [\App\Http\Controllers\Frontpage\StaticpageController::class, 'domain'])->name('domain');
Route::get('/hosting', [\App\Http\Controllers\Frontpage\StaticpageController::class, 'hosting'])->name('hosting');
Route::get('/installation', [\App\Http\Controllers\Frontpage\StaticpageController::class, 'installationService'])->name('installation');
// Laravel service
Route::get('/laravel', [\App\Http\Controllers\Frontpage\StaticpageController::class, 'laravel'])->name('laravel');
// Wordpress service
Route::get('/wordpress', [\App\Http\Controllers\Frontpage\StaticpageController::class, 'wordpress'])->name('wordpress');
// App installation service
Route::get('/app-installation', [\App\Http\Controllers\Frontpage\StaticpageController::class, 'appinstallation'])->name('appinstallation');
// contact form submit
Route::post('/contact/submit', [\App\Http\Controllers\MessageController::class, 'store'])->name('contact.submit');

Route::get('/blogs', [PostController::class, 'index'])->name('post.index');
Route::get('/blog/{slug}', [PostController::class, 'show'])->name('post.show');
// archive route
Route::get('/blog/archive/{month}/{year}', [PostController::class, 'archive'])->name('post.archive');
Route::get('/blog/archive/{slug}', [PostController::class, 'archive'])->name('post.category');
// author route
Route::get('/blog/author/{id}', [PostController::class, 'author'])->name('post.author');

// portfolio route
Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');

// videos route
Route::get('/videos', [VideosController::class, 'videos'])->name('videos.index');
Route::get('/video/{id}', [VideosController::class, 'show'])->name('videos.show');

// checkDomainAvailability

Route::post('/check-domain', [\App\Http\Controllers\Frontpage\DomaincheckController::class, 'checkDomainAvailability'])->name('domain.check');

Route::fallback(function () {
    return response()->view('frontpages.static.pagenotfound', [], 404);
});

Route::middleware('set_locale')->group(function () {
    Route::get('/lang/{locale}', [LanguageController::class, 'switch'])
        ->where('locale', 'en|ar|bn')
        ->name('language.switch');
});

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Frontpage\ProfileController::class, 'show'])->name('dashboard');
    Route::get('/profile', [\App\Http\Controllers\Frontpage\ProfileController::class, 'show'])->name('profile.show');

    Route::get('/profile/edit', [\App\Http\Controllers\Frontpage\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [\App\Http\Controllers\Frontpage\ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/change-password', [\App\Http\Controllers\Frontpage\ProfileController::class, 'changePasswordForm'])->name('profile.change_password');
    Route::post('/profile/change-password', [\App\Http\Controllers\Frontpage\ProfileController::class, 'changePassword'])->name('profile.change_password.post');

    // add comment
    Route::post('/comments', [\App\Http\Controllers\CommentController::class, 'store'])->name('comments.store');
    // edit comment
    Route::get('/comments/{comment}/edit', [\App\Http\Controllers\CommentController::class, 'edit'])->name('comments.edit');
    Route::put('/comments/{comment}', [\App\Http\Controllers\CommentController::class, 'update'])->name('comments.update');
    Route::delete('/comments/{comment}', [\App\Http\Controllers\CommentController::class, 'destroy'])->name('comments.destroy');

});
