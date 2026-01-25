<?php

namespace App\Events;

use App\Models\MaintenanceRequest;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MaintenanceRequestAssigned{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public MaintenanceRequest $maintenanceRequest,
        public User $assignedBy,
        public ?int $previousTechnicianId = null
    ){}
}
