<?php

use App\Http\Controllers\Auth\AuthenticationController;
use App\Http\Controllers\MaintenanceRequest\MaintenanceRequestController;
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

Route::middleware(['auth:sanctum', 'extract.token.claims'])
     ->controller(MaintenanceRequestController::class)
     ->prefix("maintenance-requests")->group(function(){
        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::get('/{maintenanceRequest}', 'show');
        Route::patch('/{maintenanceRequest}/assign', 'assign');
        Route::patch('/{maintenanceRequest}/status', 'updateStatus');
    });
