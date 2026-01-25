<?php

namespace App\Data\Auth;

use App\Enums\UserRole;
use App\Models\User;
use Spatie\LaravelData\Attributes\Validation\Email;
use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\Same;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Unique;
use Spatie\LaravelData\Data;

class RegisterData extends Data{
    public function __construct(
        #[Required, StringType, Max(255)]
        public string $name,
        #[Required, Email, Max(255), Unique(User::class, 'email')]
        public string $email,
        #[Required, StringType, Min(8), Max(255)]
        public string $password,
        #[Required, StringType, Min(8), Max(255), Same("password")]
        public string $passwordConfirmation,
        public ?UserRole $role = null,
    ){}
}
