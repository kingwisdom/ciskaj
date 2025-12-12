<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class . '@index');
Route::get('/about', HomeController::class . '@about');
Route::get('/contact', HomeController::class . '@contact');
Route::get('/courses', HomeController::class . '@courses');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('pages.index');
    });
});
