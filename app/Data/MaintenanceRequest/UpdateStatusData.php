<?php

namespace App\Data\MaintenanceRequest;

use App\Enums\Status;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Data;

class UpdateStatusData extends Data{
    public function __construct(
        #[Required]
        public Status $status,
    ){}
}
