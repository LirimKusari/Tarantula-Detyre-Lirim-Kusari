<?php

namespace App\Http\Controllers\Admin;

use App\Data\Admin\BulkDropData;
use App\Data\Admin\BulkEnrollData;
use App\Data\Admin\ChangeRoleData;
use App\Data\Admin\CourseAnalyticsData;
use App\Data\Admin\ListUsersData;
use App\Data\Admin\UpdateUserData;
use App\Http\Controllers\Controller;
use App\Http\Responses\ResponseBuilder;
use App\Services\AdminService\AdminServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class AdminController extends Controller{
    public function __construct(
        private readonly AdminServiceInterface $adminService,
        private readonly ResponseBuilder $response
    ){}

    public function users(Request $request): JsonResponse{
        try{
            $data = ListUsersData::fromRequest($request);
            $users = $this->adminService->listUsers($data);

            return $this->response->status(200, false, 'Users retrieved')
                ->data($users)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function updateUser(int $user, Request $request): JsonResponse{
        try{
            $data = UpdateUserData::fromRequest($request, $user);
            $result = $this->adminService->updateUser($data);

            return $this->response->status(200, false, 'User updated')
                ->data($result)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function changeRole(int $user, Request $request): JsonResponse{
        try{
            $data = ChangeRoleData::fromRequest($request, $user);
            $result = $this->adminService->changeRole($data);

            return $this->response->status(200, false, 'Role updated')
                ->data($result)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function bulkEnroll(int $course, Request $request): JsonResponse{
        try{
            $data = BulkEnrollData::fromRequest($request, $course);
            $count = $this->adminService->bulkEnroll($data);

            return $this->response->status(200, false, "Enrolled {$count} students")
                ->data(['count' => $count])->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function bulkDrop(int $course, Request $request): JsonResponse{
        try{
            $data = BulkDropData::fromRequest($request, $course);
            $count = $this->adminService->bulkDrop($data);

            return $this->response->status(200, false, "Dropped {$count} students")
                ->data(['count' => $count])->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function courseAnalytics(int $course, Request $request): JsonResponse{
        try{
            $data = CourseAnalyticsData::fromRequest($request, $course);
            $analytics = $this->adminService->courseAnalytics($data);

            return $this->response->status(200, false, 'Analytics retrieved')
                ->data($analytics)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function systemAnalytics(): JsonResponse{
        try{
            $analytics = $this->adminService->systemAnalytics();

            return $this->response->status(200, false, 'Analytics retrieved')
                ->data($analytics)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }
}
