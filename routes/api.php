<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->delete('/product/{id}',[\App\Http\Controllers\ProductController::class,'destroy']);
Route::post('user',[\App\Http\Controllers\UserController::class,'store']);
Route::get('user',[\App\Http\Controllers\UserController::class,'login']);
