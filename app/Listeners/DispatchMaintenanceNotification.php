<?php

namespace App\Listeners;

use App\Events\MaintenanceRequestAssigned;
use App\Events\MaintenanceRequestCreated;
use App\Events\MaintenanceRequestStatusChanged;
use App\Jobs\SendMaintenanceNotification;

class DispatchMaintenanceNotification{
    public function handleCreated(MaintenanceRequestCreated $event): void{
        SendMaintenanceNotification::dispatch(
            $event->maintenanceRequest,
            'created',
            ['created_by' => $event->maintenanceRequest->user_id]
        );
    }

    public function handleAssigned(MaintenanceRequestAssigned $event): void{
        SendMaintenanceNotification::dispatch(
            $event->maintenanceRequest,
            'assigned',
            [
                'assigned_by'   => $event->assignedBy->id,
                'technician_id' => $event->maintenanceRequest->technician_id,
            ]
        );
    }

    public function handleStatusChanged(MaintenanceRequestStatusChanged $event): void{
        SendMaintenanceNotification::dispatch(
            $event->maintenanceRequest,
            'status_changed',
            [
                'previous_status' => $event->previousStatus->value,
                'new_status'      => $event->maintenanceRequest->status->value,
                'changed_by'      => $event->changedBy->id,
            ]
        );
    }

    public function subscribe($events): array{
        return [
            MaintenanceRequestCreated::class       => 'handleCreated',
            MaintenanceRequestAssigned::class      => 'handleAssigned',
            MaintenanceRequestStatusChanged::class => 'handleStatusChanged',
        ];
    }
}
