<?php

use App\Http\Controllers\OrderController;
use App\Http\Middleware\EnsureTokenIsValid;
use Illuminate\Support\Facades\Route;

// نفس الـ pipeline: الطلب بيعدي على الـ middleware وبعدين الكنترولر
Route::post('/orders', [OrderController::class, 'store'])
    ->middleware(EnsureTokenIsValid::class);
