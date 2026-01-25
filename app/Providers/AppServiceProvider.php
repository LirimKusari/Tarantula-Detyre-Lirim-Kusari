<?php

namespace App\Providers;

<<<<<<< Updated upstream
=======
use App\Models\PersonalAccessToken;
use App\Repositories\MaintenanceActivityRepository\MaintenanceActivityRepository;
use App\Repositories\MaintenanceActivityRepository\MaintenanceActivityRepositoryInterface;
use App\Repositories\MaintenanceRequestRepository\MaintenanceRequestRepository;
use App\Repositories\MaintenanceRequestRepository\MaintenanceRequestRepositoryInterface;
use App\Repositories\UserRepository\UserRepository;
use App\Repositories\UserRepository\UserRepositoryInterface;
use App\Services\AuthenticationService\AuthenticationService;
use App\Services\AuthenticationService\AuthenticationServiceInterface;
>>>>>>> Stashed changes
use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\Sanctum;

class AppServiceProvider extends ServiceProvider{
    public function register(): void{
<<<<<<< Updated upstream
        //
=======
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(MaintenanceRequestRepositoryInterface::class, MaintenanceRequestRepository::class);
        $this->app->bind(MaintenanceActivityRepositoryInterface::class, MaintenanceActivityRepository::class);

        $this->app->bind(AuthenticationServiceInterface::class, AuthenticationService::class);
>>>>>>> Stashed changes
    }

    public function boot(): void{
        Sanctum::usePersonalAccessTokenModel(PersonalAccessToken::class);
    }
}
