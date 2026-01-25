<?php

namespace App\Events;

use App\Enums\Status;
use App\Models\MaintenanceRequest;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MaintenanceRequestStatusChanged{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public MaintenanceRequest $maintenanceRequest,
        public Status $previousStatus,
        public User $changedBy
    ){}
}
