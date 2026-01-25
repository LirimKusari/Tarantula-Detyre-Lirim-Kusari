<?php

namespace App\Http\Controllers\MaintenanceRequest;

use App\Data\MaintenanceRequest\AssignMaintenanceRequestData;
use App\Data\MaintenanceRequest\CreateMaintenanceRequestData;
use App\Data\MaintenanceRequest\UpdateStatusData;
use App\Http\Controllers\Controller;
use App\Http\Responses\ResponseBuilder;
use App\Models\MaintenanceRequest;
use App\Services\MaintenanceRequestService\MaintenanceRequestServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class MaintenanceRequestController extends Controller{
    public function __construct(
        private readonly MaintenanceRequestServiceInterface $maintenanceRequestService,
        private readonly ResponseBuilder $response
    ){}

    public function index(Request $request): JsonResponse{
        try{
            $perPage = $request->get('per_page', 15);
            $result  = $this->maintenanceRequestService->list($perPage);

            return $this->response->status(200, false, 'Maintenance requests retrieved successfully')
                ->data($result)->build();
        } catch(Throwable $e){

            return $this->response->fromException($e)->build();
        }
    }

    public function show(int $id): JsonResponse{
        try{
            $result = $this->maintenanceRequestService->show($id);

            return $this->response->status(200, false, 'Maintenance request retrieved successfully')
                ->data($result)->build();
        } catch(Throwable $e){

            return $this->response->fromException($e)->build();
        }
    }

    public function store(CreateMaintenanceRequestData $data, Request $request): JsonResponse{
        try{
            $user   = $request->user();
            $result = $this->maintenanceRequestService->create($data, $user);

            return $this->response->status(201, false, 'Maintenance request created successfully')
                ->data($result)->build();
        } catch(Throwable $e){

            return $this->response->fromException($e)->build();
        }
    }

    public function assign(AssignMaintenanceRequestData $data, MaintenanceRequest $maintenanceRequest, Request $request): JsonResponse{
        try{
            $user   = $request->user();
            $result = $this->maintenanceRequestService->assign($maintenanceRequest, $data, $user);

            return $this->response->status(200, false, 'Technician assigned successfully')
                ->data($result)->build();
        } catch(Throwable $e){

            return $this->response->fromException($e)->build();
        }
    }

    public function updateStatus(UpdateStatusData $data, MaintenanceRequest $maintenanceRequest, Request $request): JsonResponse{
        try{
            $user   = $request->user();
            $result = $this->maintenanceRequestService->updateStatus($maintenanceRequest, $data, $user);

            return $this->response->status(200, false, 'Status updated successfully')
                ->data($result)->build();
        } catch(Throwable $e){

            return $this->response->fromException($e)->build();
        }
    }
}
