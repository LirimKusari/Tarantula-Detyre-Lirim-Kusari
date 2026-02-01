<?php

namespace App\Data\Course;

use Spatie\LaravelData\Data;

class CourseEnrollmentsData extends Data{
    public function __construct(
        public int $courseId,
        public int $userId,
    ){}

    public static function fromRequest(\Illuminate\Http\Request $request, int $courseId): self{
        return new self(
            courseId: $courseId,
            userId: (int) $request->get('userId'),
        );
    }
}
