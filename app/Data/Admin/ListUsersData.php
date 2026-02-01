<?php

namespace App\Data\Admin;

use Spatie\LaravelData\Data;

class ListUsersData extends Data{
    public function __construct(
        public int $perPage = 15,
    ){}

    public static function fromRequest(\Illuminate\Http\Request $request): self{
        return new self(
            perPage: (int) ($request->query('per_page') ?? 15),
        );
    }
}
