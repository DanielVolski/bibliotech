<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

//Route::get('/users', [UserController::class, 'getAll']);
//Route::get('/users/{id}', [UserController::class, 'get']);
//Route::post('/users', [UserController::class, 'create']);
//Route::patch('/users/{id}', [UserController::class, 'update']);
//Route::delete('/users/{id}', [UserController::class, 'delete']);

Route::controller(UserController::class)
->group(function () {
    Route::post('/users/login', 'login');

    Route::post('/users/logout', 'logout')
    ->middleware('auth:sanctum');

    Route::middleware(['auth:sanctum', 'admin'])
    ->group(function () {
        Route::get('/users', 'getAll');
        Route::get('/users/{id}', 'get');
        Route::post('/users', 'create');
        Route::patch('/users/{id}', 'update');
        Route::delete('/users/{id}', 'delete');
    });
});

Route::controller(BookController::class)
->middleware(['auth:sanctum', 'admin'])
->group(function () {
    Route::get('/books', 'getAll');
    Route::get('/books/{id}', 'get');
    Route::post('/books', 'create');
    Route::patch('/books/{id}', 'update');
    Route::delete('/books/{id}', 'delete');
    Route::post('/books/new-copies/{id}', 'newCopies');
});

Route::controller(LoanController::class)
->middleware('auth:sanctum')
->group(function () {
    Route::post('/loans/check-in', 'checkIn');
    Route::post('/loans/check-out', 'checkOut');
    Route::get('/loans/{id}', 'get');
    Route::get('/loans', 'getAll');
});
