<?php

namespace App\Data\Dashboard;

use Spatie\LaravelData\Data;

class StudentDashboardData extends Data{
    public function __construct(
        public int $userId,
    ){}

    public static function fromRequest(\Illuminate\Http\Request $request): self{
        return new self(
            userId: (int) $request->get('userId'),
        );
    }
}
