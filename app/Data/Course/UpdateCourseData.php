<?php

namespace App\Data\Course;

use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Data;

class UpdateCourseData extends Data{
    public function __construct(
        public int $courseId,
        public int $userId,
        public ?string $name = null,
        public ?string $description = null,
        #[StringType, Max(50)]
        public ?string $code = null,
        public ?string $enrollmentDeadline = null,
        public ?string $dropDeadline = null,
    ){}

    public static function fromRequest(\Illuminate\Http\Request $request, int $courseId): self{
        return new self(
            courseId: $courseId,
            userId: (int) $request->get('userId'),
            name: $request->input('name'),
            description: $request->input('description'),
            code: $request->input('code'),
            enrollmentDeadline: $request->input('enrollmentDeadline'),
            dropDeadline: $request->input('dropDeadline'),
        );
    }
}
