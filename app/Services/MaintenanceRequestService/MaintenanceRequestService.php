<?php

namespace App\Services\MaintenanceRequestService;

use App\Data\MaintenanceRequest\AssignMaintenanceRequestData;
use App\Data\MaintenanceRequest\CreateMaintenanceRequestData;
use App\Data\MaintenanceRequest\UpdateStatusData;
use App\Enums\Status;
use App\Events\MaintenanceRequestAssigned;
use App\Events\MaintenanceRequestCreated;
use App\Events\MaintenanceRequestStatusChanged;
use App\Models\MaintenanceRequest;
use App\Repositories\MaintenanceRequestRepository\MaintenanceRequestRepositoryInterface;
use App\Repositories\UserRepository\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class MaintenanceRequestService implements MaintenanceRequestServiceInterface{
    public function __construct(
        private readonly MaintenanceRequestRepositoryInterface $maintenanceRequestRepository,
        private readonly UserRepositoryInterface $userRepository
    ){}

    public function list(int $perPage = 15): LengthAwarePaginator{
        // todo might want format this before returning
        return $this->maintenanceRequestRepository->paginate($perPage);
    }

    public function show(int $id): MaintenanceRequest{
        return $this->maintenanceRequestRepository->findWithRelations($id);
    }

    public function create(CreateMaintenanceRequestData $data, int $userId): MaintenanceRequest{
        $user = $this->userRepository->findOrFail($userId);

        return DB::transaction(function() use ($data, $user){
            $imagePath = null;

            if($data->image){
                $imagePath = $this->maintenanceRequestRepository->storeImage($data->image);
            }

            $createMaintenanceRequestArray = [
                'title'       => $data->title,
                'description' => $data->description,
                'priority'    => $data->priority,
                'status'      => Status::Open,
                'user_id'     => $user->id,
                'image_path'  => $imagePath,
            ];

            $maintenanceRequest = $this->maintenanceRequestRepository->create($createMaintenanceRequestArray);

            event(new MaintenanceRequestCreated($maintenanceRequest));

            return $maintenanceRequest;
        });
    }

    public function assign(
        MaintenanceRequest $maintenanceRequest, AssignMaintenanceRequestData $data, int $assignedByUserId
    ): MaintenanceRequest{
        $assignedBy = $this->userRepository->findOrFail($assignedByUserId);

        if(!$assignedBy->isAdmin()){
            throw new AccessDeniedHttpException('Only admins can assign technicians');
        }

        $technician = $this->userRepository->findOrFail($data->technician_id);

        if(!$technician->isTechnician()){
            throw new InvalidArgumentException('User is not a technician');
        }

        return DB::transaction(function() use ($maintenanceRequest, $technician, $assignedBy){
            $previousTechnicianId = $maintenanceRequest->technician_id;

            $updateMaintenanceRequestArray = [
                'technician_id' => $technician->id,
                'status'        => Status::Assigned,
            ];

            $maintenanceRequest = $this->maintenanceRequestRepository->update($maintenanceRequest, $updateMaintenanceRequestArray);

            event(new MaintenanceRequestAssigned($maintenanceRequest, $assignedBy, $previousTechnicianId));

            return $maintenanceRequest;
        });
    }

    public function updateStatus(MaintenanceRequest $maintenanceRequest, UpdateStatusData $data, int $changedByUserId
    ): MaintenanceRequest{
        $changedBy = $this->userRepository->findOrFail($changedByUserId);

        if($maintenanceRequest->technician_id !== $changedBy->id){
            throw new AccessDeniedHttpException('Only the assigned technician can update status');
        }

        $allowedTransitions = $this->getAllowedTransitions($maintenanceRequest->status);

        $isValidTransition = in_array($data->status, $allowedTransitions, true);

        if(!$isValidTransition){
            throw new InvalidArgumentException(
                "Cannot transition from {$maintenanceRequest->status->label()} to {$data->status->label()}"
            );
        }

        return DB::transaction(function() use ($maintenanceRequest, $data, $changedBy){
            $previousStatus = $maintenanceRequest->status;

            $updateMaintenanceRequestArray = [
                'status' => $data->status,
            ];

            $maintenanceRequest = $this->maintenanceRequestRepository->update($maintenanceRequest, $updateMaintenanceRequestArray);

            event(new MaintenanceRequestStatusChanged($maintenanceRequest, $previousStatus, $changedBy));

            return $maintenanceRequest;
        });
    }

    private function getAllowedTransitions(Status $currentStatus): array{
        return match ($currentStatus) {
            Status::Open => [Status::Assigned, Status::Cancelled],
            Status::Assigned => [Status::InProgress, Status::Cancelled],
            Status::InProgress => [Status::Assigned, Status::Completed, Status::Cancelled],
            Status::Completed => [],
            Status::Cancelled => [],
        };
    }
}
