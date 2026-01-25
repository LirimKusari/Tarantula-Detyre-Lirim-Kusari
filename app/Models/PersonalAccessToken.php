<?php

namespace App\Models;

use Laravel\Sanctum\PersonalAccessToken as SanctumPersonalAccessToken;

class PersonalAccessToken extends SanctumPersonalAccessToken{
    protected $casts    = [
        'abilities'    => 'json',
        'claims'       => 'json',
        'last_used_at' => 'datetime',
        'expires_at'   => 'datetime',
    ];
    protected $fillable = [
        'name',
        'token',
        'abilities',
        'claims',
        'expires_at',
    ];
}
