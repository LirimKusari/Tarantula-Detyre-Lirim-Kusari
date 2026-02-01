<?php

namespace App\Data\Assignment;

use Spatie\LaravelData\Data;

class BulkGradeData extends Data{
    public function __construct(
        public int $userId,
        public array $grades, // [submissionId => ['grade' => float, 'feedback' => ?string]]
    ){}

    public static function fromRequest(\Illuminate\Http\Request $request): self{
        return new self(
            userId: (int) $request->get('userId'),
            grades: $request->input('grades', []),
        );
    }
}
