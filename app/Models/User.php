<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail{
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

    public function isProfessor(): bool{
        return $this->role === UserRole::Professor;
    }

    public function isTA(): bool{
        return $this->role === UserRole::TA;
    }

    public function isStudent(): bool{
        return $this->role === UserRole::Student;
    }

    public function coursesTaught(): HasMany{
        return $this->hasMany(Course::class, 'professor_id');
    }

    public function enrollments(): HasMany{
        return $this->hasMany(CourseEnrollment::class);
    }

    public function enrolledCourses(): BelongsToMany{
        return $this->belongsToMany(Course::class, 'course_enrollments', 'user_id', 'course_id')
            ->withPivot('enrolled_at')
            ->withTimestamps();
    }

    public function submissions(): HasMany{
        return $this->hasMany(Submission::class);
    }

    public function notifications(): HasMany{
        return $this->hasMany(Notification::class)->orderByDesc('created_at');
    }

    public function notificationPreferences(): HasMany{
        return $this->hasMany(NotificationPreference::class);
    }

    public function sendEmailVerificationNotification(): void{
        $this->notify(new VerifyEmailNotification);
    }
}
