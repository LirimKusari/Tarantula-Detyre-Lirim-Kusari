<?php

namespace App\Data\Assignment;

use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Attributes\Validation\Numeric;
use Spatie\LaravelData\Data;

class GradeSubmissionData extends Data{
    public function __construct(
        public int $submissionId,
        public int $userId,
        #[Numeric, Min(0), Max(100)]
        public float $grade,
        public ?string $feedback = null,
    ){}

    public static function fromRequest(\Illuminate\Http\Request $request, int $submissionId): self{
        return new self(
            submissionId: $submissionId,
            userId: (int) $request->get('userId'),
            grade: (float) $request->input('grade'),
            feedback: $request->input('feedback'),
        );
    }
}
