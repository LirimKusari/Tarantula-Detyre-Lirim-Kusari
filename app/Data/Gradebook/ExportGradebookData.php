<?php

namespace App\Data\Gradebook;

use Spatie\LaravelData\Data;

class ExportGradebookData extends Data{
    public function __construct(
        public int $courseId,
        public int $userId,
        public string $format = 'csv',
    ){}

    public static function fromRequest(\Illuminate\Http\Request $request): self{
        return new self(
            courseId: (int) $request->query('course_id'),
            userId: (int) $request->get('userId'),
            format: $request->query('format', 'csv'),
        );
    }
}
