<?php

namespace App\Data\Assignment;

use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Data;

class CreateAssignmentData extends Data{
    public function __construct(
        public int $userId,
        #[Required]
        public int $courseId,
        #[Required, StringType, Max(255)]
        public string $title,
        public ?string $description = null,
        #[Required]
        public string $deadline,
        public ?array $rubric = null,
    ){}

    public static function fromRequest(\Illuminate\Http\Request $request): self{
        return new self(
            userId: (int) $request->get('userId'),
            courseId: (int) $request->input('courseId'),
            title: $request->input('title'),
            description: $request->input('description'),
            deadline: $request->input('deadline'),
            rubric: $request->input('rubric'),
        );
    }
}
