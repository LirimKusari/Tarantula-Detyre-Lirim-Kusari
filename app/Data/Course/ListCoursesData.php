<?php

namespace App\Data\Course;

use Spatie\LaravelData\Data;

class ListCoursesData extends Data{
    public function __construct(
        public int $userId,
        public int $role,
    ){}

    public static function fromRequest(\Illuminate\Http\Request $request): self{
        return new self(
            userId: (int) $request->get('userId'),
            role: (int) $request->get('role'),
        );
    }
}
