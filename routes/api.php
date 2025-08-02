<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RegisterController;
use App\Http\Controllers\Api\AuthenicationController;

Route::get('/user', function (Request $request) {
    return $request->all();
});

Route::post('/user/register', [RegisterController::class, 'register'])->name('user.register');
Route::post('/user/login', [AuthenicationController::class, 'login'])->name('user.login');
Route::post('/user/logout', [AuthenicationController::class, 'logout'])->name('user.logout');
