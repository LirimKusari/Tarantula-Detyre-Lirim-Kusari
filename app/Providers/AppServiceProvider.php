<?php

namespace App\Providers;

use App\Http\Responses\ResponseBuilder;
use App\Models\PersonalAccessToken;
use App\Repositories\MaintenanceActivityRepository\MaintenanceActivityRepository;
use App\Repositories\MaintenanceActivityRepository\MaintenanceActivityRepositoryInterface;
use App\Repositories\MaintenanceRequestRepository\MaintenanceRequestRepository;
use App\Repositories\MaintenanceRequestRepository\MaintenanceRequestRepositoryInterface;
use App\Repositories\UserRepository\UserRepository;
use App\Repositories\UserRepository\UserRepositoryInterface;
use App\Services\AuthenticationService\AuthenticationService;
use App\Services\AuthenticationService\AuthenticationServiceInterface;
use App\Services\MaintenanceRequestService\MaintenanceRequestService;
use App\Services\MaintenanceRequestService\MaintenanceRequestServiceInterface;
use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\Sanctum;

class AppServiceProvider extends ServiceProvider{
    public function register(): void{
        // Repositories
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(MaintenanceRequestRepositoryInterface::class, MaintenanceRequestRepository::class);
        $this->app->bind(MaintenanceActivityRepositoryInterface::class, MaintenanceActivityRepository::class);

        // Services
        $this->app->bind(AuthenticationServiceInterface::class, AuthenticationService::class);
        $this->app->bind(MaintenanceRequestServiceInterface::class, MaintenanceRequestService::class);

        // Response builder - scoped to request lifecycle (new instance per request)
        $this->app->scoped(ResponseBuilder::class, function(){
            return new ResponseBuilder();
        });
    }

    public function boot(): void{
        Sanctum::usePersonalAccessTokenModel(PersonalAccessToken::class);
    }
}
