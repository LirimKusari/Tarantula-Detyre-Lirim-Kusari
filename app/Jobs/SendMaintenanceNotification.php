<?php

namespace App\Jobs;

use App\Enums\NotificationType;
use App\Models\MaintenanceRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendMaintenanceNotification implements ShouldQueue{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public MaintenanceRequest $maintenanceRequest,
        public NotificationType $notificationType,
        public array $metadata = []
    ){}

    public function handle(): void{
        Log::info("Maintenance notification sent", [
            'type'                   => $this->notificationType->value,
            'maintenance_request_id' => $this->maintenanceRequest->id,
            'title'                  => $this->maintenanceRequest->title,
            'status'                 => $this->maintenanceRequest->status->label(),
            'metadata'               => $this->metadata,
        ]);
    }
}
