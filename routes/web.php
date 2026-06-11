<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleController;
Route::get('/', function () {
    return view('welcome');
});


Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.login');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');
Route::get('/dashboard', function () {
    return 'You are logged in as '.auth()->user()->name;
})->middleware('auth');