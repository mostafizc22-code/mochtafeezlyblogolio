<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return view('frontpages.profile.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');



require __DIR__.'/auth.php';
require __DIR__.'/admin/routes.php';
require __DIR__.'/frontpage/routes.php';
