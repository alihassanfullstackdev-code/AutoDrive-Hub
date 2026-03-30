<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\PageController\FleetController;
use App\Http\Controllers\PageController\AboutController;
use App\Http\Controllers\PageController\ServicesController;
use App\Http\Controllers\PageController\GalleryController;
use App\Http\Controllers\PageController\BlogController;
use App\Http\Controllers\PageController\ContactController;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Welcome'); // Ye 'Welcome.vue' file ko call karta hai
});
Route::resource('about',AboutController::class);
Route::resource('fleet',FleetController::class);
Route::resource('services',ServicesController::class);
Route::resource('gallery',GalleryController::class);
Route::resource('blog',BlogController::class);
Route::resource('contact',ContactController::class);

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/settings.php';
