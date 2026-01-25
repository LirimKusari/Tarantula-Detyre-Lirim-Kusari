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

    //TODO get the format file from teams, and format everythign
    public function index(Request $request): JsonResponse{
        $perPage = $request->get('perPage', 15);
        try{
            $result = $this->maintenanceRequestService->list($perPage);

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
        $userId = $request->get('userId');
        try{
            $result = $this->maintenanceRequestService->create($data, $userId);

            return $this->response->status(201, false, 'Maintenance request created successfully')
                                  ->data($result)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function assign(AssignMaintenanceRequestData $data, MaintenanceRequest $maintenanceRequest, Request $request
    ): JsonResponse{
        $userId = $request->get('userId');

        try{
            $result = $this->maintenanceRequestService->assign($maintenanceRequest, $data, $userId);

            return $this->response->status(200, false, 'Technician assigned successfully')
                                  ->data($result)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }

    public function updateStatus(UpdateStatusData $data, MaintenanceRequest $maintenanceRequest, Request $request
    ): JsonResponse{
        $userId = $request->get('userId');

        try{
            $result = $this->maintenanceRequestService->updateStatus($maintenanceRequest, $data, $userId);

            return $this->response->status(200, false, 'Status updated successfully')
                                  ->data($result)->build();
        } catch(Throwable $e){
            return $this->response->fromException($e)->build();
        }
    }
}
