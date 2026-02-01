<?php

namespace App\Data\Assignment;

use Spatie\LaravelData\Data;

class AssignmentSubmissionsData extends Data{
    public function __construct(
        public int $assignmentId,
        public int $userId,
    ){}

    public static function fromRequest(\Illuminate\Http\Request $request, int $assignmentId): self{
        return new self(
            assignmentId: $assignmentId,
            userId: (int) $request->get('userId'),
        );
    }
}
