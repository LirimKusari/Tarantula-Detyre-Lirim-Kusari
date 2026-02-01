<?php

namespace App\Data\Auth;

use Spatie\LaravelData\Attributes\Validation\Email;
use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\Same;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Data;

class ResetPasswordData extends Data{
    public function __construct(
        #[Required, Email]
        public string $email,
        #[Required, StringType]
        public string $token,
        #[Required, StringType, Min(8), Max(255)]
        public string $password,
        #[Required, StringType, Min(8), Max(255), Same("password")]
        public string $passwordConfirmation,
    ){}
}
