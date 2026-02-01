<?php

namespace App\Http\Controllers\Dashboard;

use App\Data\Dashboard\ProfessorDashboardData;
use App\Data\Dashboard\StudentDashboardData;
use App\Http\Controllers\Controller;
use App\Http\Responses\ResponseBuilder;
use App\Services\DashboardService\DashboardServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class DashboardController extends Controller{
    public function __construct(
        private readonly DashboardServiceInterface $dashboardService,
        private readonly ResponseBuilder $response
    ){}

    public function student(Request $request): JsonResponse{
        try{
            $data = StudentDashboardData::fromRequest($request);
            $result = $this->dashboardService->studentDashboard($data);

            return $this->response->status(200, false, 'Dashboard data')
                ->data($result)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function professor(Request $request): JsonResponse{
        try{
            $data = ProfessorDashboardData::fromRequest($request);
            $result = $this->dashboardService->professorDashboard($data);

            return $this->response->status(200, false, 'Dashboard data')
                ->data($result)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }
}
