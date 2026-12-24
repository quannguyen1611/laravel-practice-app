<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HelloController;
use App\Http\Controllers\CustomerController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello/{name?}', [HelloController::class, 'show']);

Route::get('/devices', [HelloController::class, 'devices']);

Route::get('/customers', [CustomerController::class, 'index']);