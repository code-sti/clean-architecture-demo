<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


//users
Route::get('/users', [\App\Http\Controllers\UserController::class, 'index']);
Route::post('/users', [\App\Http\Controllers\UserController::class, 'store']);
