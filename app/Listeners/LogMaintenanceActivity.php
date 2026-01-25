<?php

namespace App\Listeners;

use App\Enums\ActivityAction;
use App\Events\MaintenanceRequestAssigned;
use App\Events\MaintenanceRequestCreated;
use App\Events\MaintenanceRequestStatusChanged;
use App\Repositories\MaintenanceActivityRepository\MaintenanceActivityRepositoryInterface;
use Illuminate\Contracts\Queue\ShouldQueue;

class LogMaintenanceActivity implements ShouldQueue{
    public function __construct(
        private readonly MaintenanceActivityRepositoryInterface $activityRepository
    ){}

    public function handleCreated(MaintenanceRequestCreated $event): void{
        $this->activityRepository->create([
            'maintenance_request_id' => $event->maintenanceRequest->id,
            'action'                 => ActivityAction::Created,
            'metadata'               => [
                'initial_priority' => $event->maintenanceRequest->priority->value,
                'initial_status'   => $event->maintenanceRequest->status->value,
                'created_by'       => $event->maintenanceRequest->user_id,
            ],
            'created_at'             => now(),
        ]);
    }

    public function handleAssigned(MaintenanceRequestAssigned $event): void{
        $this->activityRepository->create([
            'maintenance_request_id' => $event->maintenanceRequest->id,
            'action'                 => ActivityAction::Assigned,
            'metadata'               => [
                'assigned_by'            => $event->assignedBy->id,
                'technician_id'          => $event->maintenanceRequest->technician_id,
                'previous_technician_id' => $event->previousTechnicianId,
            ],
            'created_at'             => now(),
        ]);
    }

    public function handleStatusChanged(MaintenanceRequestStatusChanged $event): void{
        $this->activityRepository->create([
            'maintenance_request_id' => $event->maintenanceRequest->id,
            'action'                 => ActivityAction::StatusChanged,
            'metadata'               => [
                'previous_status' => $event->previousStatus->value,
                'new_status'      => $event->maintenanceRequest->status->value,
                'changed_by'      => $event->changedBy->id,
            ],
            'created_at'             => now(),
        ]);
    }

    public function subscribe($events): array{
        return [
            MaintenanceRequestCreated::class       => 'handleCreated',
            MaintenanceRequestAssigned::class      => 'handleAssigned',
            MaintenanceRequestStatusChanged::class => 'handleStatusChanged',
        ];
    }
}
