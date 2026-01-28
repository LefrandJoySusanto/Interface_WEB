<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\EventDetailController;
use App\Http\Controllers\Web\EventCreateController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/home', [HomeController::class, 'index'])
    ->name('home');

Route::get('/events/create', [EventCreateController::class, 'create']);
Route::post('/events', [EventCreateController::class, 'store']);
Route::get('/events/{id}', [EventDetailController::class, 'show']);





