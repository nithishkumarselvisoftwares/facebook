<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\PostController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');
Route::post('/post', [PostController::class, 'PostData'])->middleware('auth:api');
Route::post('/getpostdata', [PostController::class, 'GetPostData'])->middleware('auth:api');
