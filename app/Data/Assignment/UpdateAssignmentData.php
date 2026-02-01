<?php

namespace App\Data\Assignment;

use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Data;

class UpdateAssignmentData extends Data{
    public function __construct(
        public int $assignmentId,
        public int $userId,
        #[StringType, Max(255)]
        public ?string $title = null,
        public ?string $description = null,
        public ?string $deadline = null,
        public ?array $rubric = null,
    ){}

    public static function fromRequest(\Illuminate\Http\Request $request, int $assignmentId): self{
        return new self(
            assignmentId: $assignmentId,
            userId: (int) $request->get('userId'),
            title: $request->input('title'),
            description: $request->input('description'),
            deadline: $request->input('deadline'),
            rubric: $request->input('rubric'),
        );
    }
}
