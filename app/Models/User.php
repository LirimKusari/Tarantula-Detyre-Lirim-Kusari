<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable{
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];
    protected $hidden   = [
        'password',
        'remember_token',
    ];

    protected function casts(): array{
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'role'              => UserRole::class,
        ];
    }

    public function isAdmin(): bool{
        return $this->role === UserRole::Admin;
    }

    public function isTechnician(): bool{
        return $this->role === UserRole::Technician;
    }

    public function isUser(): bool{
        return $this->role === UserRole::User;
    }

    public function maintenanceRequests(): HasMany{
        return $this->hasMany(MaintenanceRequest::class, 'user_id');
    }

    public function assignedMaintenanceRequests(): HasMany{
        return $this->hasMany(MaintenanceRequest::class, 'technician_id');
    }
}
