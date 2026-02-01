<?php

namespace App\Data\Admin;

use Spatie\LaravelData\Attributes\Validation\Email;
use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Data;

class UpdateUserData extends Data{
    public function __construct(
        public int $userId,
        #[StringType, Max(255)]
        public ?string $name = null,
        #[Email]
        public ?string $email = null,
    ){}

    public static function fromRequest(\Illuminate\Http\Request $request, int $userId): self{
        return new self(
            userId: $userId,
            name: $request->input('name'),
            email: $request->input('email'),
        );
    }
}
