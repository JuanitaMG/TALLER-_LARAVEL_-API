<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PhoneController;
use App\Http\Controllers\CategoryController;


Route::get('categories/active/phones', [CategoryController::class, 'activeWithPhones']);


Route::apiResource('phones', PhoneController::class);
Route::apiResource('categories', CategoryController::class);