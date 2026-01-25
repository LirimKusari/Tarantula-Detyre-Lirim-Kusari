<?php

namespace App\Data\Auth;

use App\Models\User;
use Spatie\LaravelData\Data;

class AuthResponseData extends Data{
    public function __construct(
        public User $user,
        public string $token,
    ){}
}
