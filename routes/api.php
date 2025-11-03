<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;


//users
Route::apiResource('users', UserController::class);
//products
Route::apiResource('products', ProductController::class);
