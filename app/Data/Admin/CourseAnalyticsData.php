<?php

namespace App\Data\Admin;

use Spatie\LaravelData\Data;

class CourseAnalyticsData extends Data{
    public function __construct(
        public int $courseId,
    ){}

    public static function fromRequest(\Illuminate\Http\Request $request, int $courseId): self{
        return new self(
            courseId: $courseId,
        );
    }
}
