<?php

namespace App\Data\Admin;

use App\Enums\UserRole;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Data;

class ChangeRoleData extends Data{
    public function __construct(
        public int $userId,
        #[Required]
        public UserRole $role,
    ){}

    public static function fromRequest(\Illuminate\Http\Request $request, int $userId): self{
        return new self(
            userId: $userId,
            role: UserRole::from((int) $request->input('role')),
        );
    }
}
