<?php

namespace App\Data\MaintenanceRequest;

use App\Enums\Priority;
use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Data;

class CreateMaintenanceRequestData extends Data{
    public function __construct(
        #[Required, StringType, Max(255)]
        public string $title,
        #[Required, StringType]
        public string $description,
        #[Required]
        public Priority $priority,
        public ?UploadedFile $image = null,
    ){}
}
