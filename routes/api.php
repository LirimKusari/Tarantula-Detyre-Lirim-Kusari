<?php

use App\Http\Controllers\Auth\AuthenticationController;
use Illuminate\Support\Facades\Route;

Route::controller(AuthenticationController::class)
     ->prefix("auth")->group(function(){
        Route::post('/register', 'register');
        Route::post('/login', 'login');
    });

Route::middleware(['auth:sanctum', 'extract.token.claims'])
     ->controller(AuthenticationController::class)
     ->prefix("auth")->group(function(){
        Route::get('/user', "user");
        Route::post('/logout', "logout");
    });



