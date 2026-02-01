<?php

namespace App\Data\Course;

use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Unique;
use Spatie\LaravelData\Data;

class CreateCourseData extends Data{
    public function __construct(
        public int $userId,
        #[Required, StringType, Max(255)]
        public string $name,
        public ?string $description = null,
        #[Required, StringType, Max(50), Unique(\App\Models\Course::class, 'code')]
        public string $code,
        public ?string $enrollmentDeadline = null,
        public ?string $dropDeadline = null,
    ){}

    public static function fromRequest(\Illuminate\Http\Request $request): self{
        return new self(
            userId: (int) $request->get('userId'),
            name: $request->input('name'),
            description: $request->input('description'),
            code: $request->input('code'),
            enrollmentDeadline: $request->input('enrollmentDeadline'),
            dropDeadline: $request->input('dropDeadline'),
        );
    }
}
