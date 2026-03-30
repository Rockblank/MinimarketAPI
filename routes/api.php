<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Satu baris ini otomatis mencakup: index, store, show, update, dan destroy
Route::apiResource('products', ProductController::class);
