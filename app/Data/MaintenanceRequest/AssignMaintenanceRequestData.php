<?php

namespace App\Data\MaintenanceRequest;

use Spatie\LaravelData\Attributes\Validation\Exists;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Data;

class AssignMaintenanceRequestData extends Data{
    public function __construct(
        #[Required, Exists('users', 'id')]
        public int $technician_id,
    ){}
}
