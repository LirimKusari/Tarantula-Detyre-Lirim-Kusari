<?php

namespace App\Data\Assignment;

use Spatie\LaravelData\Data;

class ShowAssignmentData extends Data{
    public function __construct(
        public int $assignmentId,
        public int $userId,
        public int $role,
    ){}

    public static function fromRequest(\Illuminate\Http\Request $request, int $assignmentId): self{
        return new self(
            assignmentId: $assignmentId,
            userId: (int) $request->get('userId'),
            role: (int) $request->get('role'),
        );
    }
}
