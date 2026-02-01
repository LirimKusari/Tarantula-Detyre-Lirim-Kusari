<?php

namespace App\Providers;

use App\Http\Responses\ResponseBuilder;
use App\Models\PersonalAccessToken;
use App\Repositories\AssignmentRepository\AssignmentRepository;
use App\Repositories\AssignmentRepository\AssignmentRepositoryInterface;
use App\Repositories\CourseEnrollmentRepository\CourseEnrollmentRepository;
use App\Repositories\CourseEnrollmentRepository\CourseEnrollmentRepositoryInterface;
use App\Repositories\CourseRepository\CourseRepository;
use App\Repositories\CourseRepository\CourseRepositoryInterface;
use App\Repositories\NotificationRepository\NotificationRepository;
use App\Repositories\NotificationRepository\NotificationRepositoryInterface;
use App\Repositories\SubmissionRepository\SubmissionRepository;
use App\Repositories\SubmissionRepository\SubmissionRepositoryInterface;
use App\Repositories\UserRepository\UserRepository;
use App\Repositories\UserRepository\UserRepositoryInterface;
use App\Services\AdminService\AdminService;
use App\Services\AdminService\AdminServiceInterface;
use App\Services\AssignmentService\AssignmentService;
use App\Services\AssignmentService\AssignmentServiceInterface;
use App\Services\AuthenticationService\AuthenticationService;
use App\Services\AuthenticationService\AuthenticationServiceInterface;
use App\Services\CourseService\CourseService;
use App\Services\CourseService\CourseServiceInterface;
use App\Services\DashboardService\DashboardService;
use App\Services\DashboardService\DashboardServiceInterface;
use App\Services\GradebookService\GradebookService;
use App\Services\GradebookService\GradebookServiceInterface;
use App\Services\NotificationService\NotificationService;
use App\Services\NotificationService\NotificationServiceInterface;
use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\Sanctum;

class AppServiceProvider extends ServiceProvider{
    public function register(): void{
        // Repositories
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(CourseRepositoryInterface::class, CourseRepository::class);
        $this->app->bind(CourseEnrollmentRepositoryInterface::class, CourseEnrollmentRepository::class);
        $this->app->bind(AssignmentRepositoryInterface::class, AssignmentRepository::class);
        $this->app->bind(SubmissionRepositoryInterface::class, SubmissionRepository::class);
        $this->app->bind(NotificationRepositoryInterface::class, NotificationRepository::class);

        // Services
        $this->app->bind(AuthenticationServiceInterface::class, AuthenticationService::class);
        $this->app->bind(CourseServiceInterface::class, CourseService::class);
        $this->app->bind(AssignmentServiceInterface::class, AssignmentService::class);
        $this->app->bind(NotificationServiceInterface::class, NotificationService::class);
        $this->app->bind(AdminServiceInterface::class, AdminService::class);
        $this->app->bind(DashboardServiceInterface::class, DashboardService::class);
        $this->app->bind(GradebookServiceInterface::class, GradebookService::class);

        // Response builder - scoped to request lifecycle (new instance per request)
        $this->app->scoped(ResponseBuilder::class, function(){
            return new ResponseBuilder();
        });
    }

    public function boot(): void{
        Sanctum::usePersonalAccessTokenModel(PersonalAccessToken::class);
    }
}
