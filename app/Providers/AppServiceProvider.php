<?php

namespace App\Providers;

use App\Repositories\MaintenanceActivityRepository\MaintenanceActivityRepository;
use App\Repositories\MaintenanceActivityRepository\MaintenanceActivityRepositoryInterface;
use App\Repositories\MaintenanceRequestRepository\MaintenanceRequestRepository;
use App\Repositories\MaintenanceRequestRepository\MaintenanceRequestRepositoryInterface;
use App\Repositories\UserRepository\UserRepository;
use App\Repositories\UserRepository\UserRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider{
    public function register(): void{
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(MaintenanceRequestRepositoryInterface::class, MaintenanceRequestRepository::class);
        $this->app->bind(MaintenanceActivityRepositoryInterface::class, MaintenanceActivityRepository::class);
    }

    public function boot(): void{
        //
    }
}
