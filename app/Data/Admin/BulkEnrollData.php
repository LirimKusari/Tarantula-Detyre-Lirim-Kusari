<?php

namespace App\Data\Admin;

use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Data;

class BulkEnrollData extends Data{
    public function __construct(
        public int $courseId,
        #[Required]
        public array $studentIds,
    ){}

    public static function fromRequest(\Illuminate\Http\Request $request, int $courseId): self{
        return new self(
            courseId: $courseId,
            studentIds: $request->input('student_ids', []),
        );
    }
}
