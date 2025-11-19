<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryController;

Route::get('/ping', fn () => response()->json(['message' => 'API works ✅']));

Route::apiResource('categories', CategoryController::class);
