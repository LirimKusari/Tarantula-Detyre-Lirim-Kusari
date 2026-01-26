<?php

namespace App\Listeners;

use App\Enums\ActivityAction;
use App\Events\MaintenanceRequestAssigned;
use App\Events\MaintenanceRequestCreated;
use App\Events\MaintenanceRequestStatusChanged;
use App\Repositories\MaintenanceActivityRepository\MaintenanceActivityRepositoryInterface;
use Illuminate\Support\Facades\Log;

class LogMaintenanceActivity{
    public function __construct(
        private readonly MaintenanceActivityRepositoryInterface $activityRepository
    ){}

    public function handleCreated(MaintenanceRequestCreated $event): void{
        try{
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

            Log::info('Maintenance activity successfully logged: Created', [
                'request_id' => $event->maintenanceRequest->id,
            ]);
        } catch(\Throwable $e){
            Log::error('Failed to log maintenance activity: Created', [
                'request_id' => $event->maintenanceRequest->id,
                'error'      => $e->getMessage(),
                'trace'      => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    public function handleAssigned(MaintenanceRequestAssigned $event): void{
        try{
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

            Log::info('Maintenance activity successfully logged: Assigned', [
                'request_id' => $event->maintenanceRequest->id,
            ]);
        } catch(\Throwable $e){
            Log::error('Failed to log maintenance activity: Assigned', [
                'request_id' => $event->maintenanceRequest->id,
                'error'      => $e->getMessage(),
                'trace'      => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    public function handleStatusChanged(MaintenanceRequestStatusChanged $event): void{
        try{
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

            Log::info('Maintenance activity successfully logged: StatusChanged', [
                'request_id' => $event->maintenanceRequest->id,
            ]);
        } catch(\Throwable $e){
            Log::error('Failed to log maintenance activity: StatusChanged', [
                'request_id' => $event->maintenanceRequest->id,
                'error'      => $e->getMessage(),
                'trace'      => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    public function subscribe($events): array{
        return [
            MaintenanceRequestCreated::class       => 'handleCreated',
            MaintenanceRequestAssigned::class      => 'handleAssigned',
            MaintenanceRequestStatusChanged::class => 'handleStatusChanged',
        ];
    }
}
