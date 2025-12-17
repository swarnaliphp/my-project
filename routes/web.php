<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\product\ProductController;
use App\Http\Controllers\HomeController;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/admin', [AdminController::class,'show']);
// Route::get('/front', [ProductController::class,'display']);

Route::get('/home',[HomeController::class,'show']);
