<?php

namespace App\Data\Assignment;

use Spatie\LaravelData\Data;

class ListAssignmentsData extends Data{
    public function __construct(
        public int $userId,
        public int $role,
        public ?int $courseId = null,
    ){}

    public static function fromRequest(\Illuminate\Http\Request $request): self{
        return new self(
            userId: (int) $request->get('userId'),
            role: (int) $request->get('role'),
            courseId: $request->query('course_id') ? (int) $request->query('course_id') : null,
        );
    }
}
