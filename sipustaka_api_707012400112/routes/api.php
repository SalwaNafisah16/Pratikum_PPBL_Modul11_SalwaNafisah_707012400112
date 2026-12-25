<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::get('/books', [BookController::class, 'index']);
Route::get('/books/{record}', [BookController::class, 'show']);
Route::get('/books/{record}/cover', [BookController::class, 'cover']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::post('/books', [BookController::class, 'store']);
    Route::patch('/books/{record}', [BookController::class, 'update']);
    Route::delete('/books/{record}', [BookController::class, 'destroy']);
    Route::get('/loans', [LoanController::class, 'index']);
    Route::post('/loans', [LoanController::class, 'store']);
    Route::get('/loans/{record}', [LoanController::class, 'show']);
    Route::patch('/loans/{record}', [LoanController::class, 'update']);
    Route::delete('/loans/{record}', [LoanController::class, 'destroy']);
});
