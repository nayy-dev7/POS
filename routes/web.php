<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\{
    HomeController,
    ProductController,
    UserController,
    SalesController
};

Route::get('/', [HomeController::class,'index']);

Route::get('/category/food-beverage', [ProductController::class,'food']);
Route::get('/category/beauty-health', [ProductController::class,'beauty']);
Route::get('/category/home-care', [ProductController::class,'homecare']);
Route::get('/category/baby-kid', [ProductController::class,'babykid']);

Route::get('/user/{id}/name/{name}', [UserController::class,'profile']);
Route::get('/sales', [SalesController::class,'index']);
