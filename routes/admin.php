<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ArticleController;
use Illuminate\Support\Facades\Route;

Route::apiResource('user' , UserController::class);
Route::apiResource('article' , ArticleController::class)->only(['index']);