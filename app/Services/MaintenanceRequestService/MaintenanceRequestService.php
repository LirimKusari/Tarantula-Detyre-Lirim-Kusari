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
use App\Models\User;
use App\Repositories\MaintenanceRequestRepository\MaintenanceRequestRepositoryInterface;
use App\Repositories\UserRepository\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class MaintenanceRequestService implements MaintenanceRequestServiceInterface{
    public function __construct(
        private readonly MaintenanceRequestRepositoryInterface $maintenanceRequestRepository,
        private readonly UserRepositoryInterface $userRepository
    ){}

    public function list(int $perPage = 15): LengthAwarePaginator{
        return $this->maintenanceRequestRepository->paginate($perPage);
    }

    public function show(int $id): MaintenanceRequest{
        $maintenanceRequest = $this->maintenanceRequestRepository->findOrFail($id);
        $maintenanceRequest->load(['user', 'technician', 'activities']);

        return $maintenanceRequest;
    }

    public function create(CreateMaintenanceRequestData $data, User $user): MaintenanceRequest{
        return DB::transaction(function() use ($data, $user){
            $imagePath = null;

            if($data->image){
                $imagePath = $data->image->store('maintenance-requests', 'public');
            }

            $maintenanceRequest = $this->maintenanceRequestRepository->create([
                'title'       => $data->title,
                'description' => $data->description,
                'priority'    => $data->priority,
                'status'      => Status::Open,
                'user_id'     => $user->id,
                'image_path'  => $imagePath,
            ]);

            event(new MaintenanceRequestCreated($maintenanceRequest));

            return $maintenanceRequest;
        });
    }

    public function assign(MaintenanceRequest $maintenanceRequest, AssignMaintenanceRequestData $data, User $assignedBy): MaintenanceRequest{
        if(!$assignedBy->isAdmin()){
            throw new AccessDeniedHttpException('Only admins can assign technicians');
        }

        $technician = $this->userRepository->findOrFail($data->technician_id);

        if(!$technician->isTechnician()){
            throw new InvalidArgumentException('User is not a technician');
        }

        return DB::transaction(function() use ($maintenanceRequest, $technician, $assignedBy){
            $previousTechnicianId = $maintenanceRequest->technician_id;

            $this->maintenanceRequestRepository->update($maintenanceRequest, [
                'technician_id' => $technician->id,
                'status'        => Status::Assigned,
            ]);

            $maintenanceRequest->refresh();

            event(new MaintenanceRequestAssigned($maintenanceRequest, $assignedBy, $previousTechnicianId));

            return $maintenanceRequest;
        });
    }

    public function updateStatus(MaintenanceRequest $maintenanceRequest, UpdateStatusData $data, User $changedBy): MaintenanceRequest{
        // Only assigned technician can update status
        if($maintenanceRequest->technician_id !== $changedBy->id){
            throw new AccessDeniedHttpException('Only the assigned technician can update status');
        }

        // Validate status transition
        $allowedTransitions = $this->getAllowedTransitions($maintenanceRequest->status);

        if(!in_array($data->status, $allowedTransitions, true)){
            throw new InvalidArgumentException(
                "Cannot transition from {$maintenanceRequest->status->label()} to {$data->status->label()}"
            );
        }

        return DB::transaction(function() use ($maintenanceRequest, $data, $changedBy){
            $previousStatus = $maintenanceRequest->status;

            $this->maintenanceRequestRepository->update($maintenanceRequest, [
                'status' => $data->status,
            ]);

            $maintenanceRequest->refresh();

            event(new MaintenanceRequestStatusChanged($maintenanceRequest, $previousStatus, $changedBy));

            return $maintenanceRequest;
        });
    }

    private function getAllowedTransitions(Status $currentStatus): array{
        return match($currentStatus){
            Status::Open       => [Status::Assigned, Status::Cancelled],
            Status::Assigned   => [Status::InProgress, Status::Cancelled],
            Status::InProgress => [Status::Assigned, Status::Completed, Status::Cancelled],
            Status::Completed  => [],
            Status::Cancelled  => [],
        };
    }
}
