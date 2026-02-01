<?php

namespace App\Data\Submission;

use Spatie\LaravelData\Data;

class ListSubmissionsData extends Data{
    public function __construct(
        public int $userId,
    ){}

    public static function fromRequest(\Illuminate\Http\Request $request): self{
        return new self(
            userId: (int) $request->get('userId'),
        );
    }
}
