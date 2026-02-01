<?php

namespace App\Data\Submission;

use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Data;

class CreateSubmissionData extends Data{
    public function __construct(
        public int $assignmentId,
        public int $userId,
        public ?UploadedFile $file = null,
    ){}

    public static function fromRequest(\Illuminate\Http\Request $request): self{
        return new self(
            assignmentId: (int) $request->input('assignment_id'),
            userId: (int) $request->get('userId'),
            file: $request->file('file'),
        );
    }
}
