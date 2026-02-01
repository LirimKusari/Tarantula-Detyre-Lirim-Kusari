<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'code',
        'enrollment_deadline',
        'drop_deadline',
        'professor_id',
    ];

    protected function casts(): array{
        return [
            'enrollment_deadline' => 'datetime',
            'drop_deadline'       => 'datetime',
        ];
    }

    public function professor(): BelongsTo{
        return $this->belongsTo(User::class, 'professor_id');
    }

    public function assignments(): HasMany{
        return $this->hasMany(Assignment::class);
    }

    public function enrollments(): HasMany{
        return $this->hasMany(CourseEnrollment::class);
    }

    public function enrolledStudents(){
        return $this->belongsToMany(User::class, 'course_enrollments', 'course_id', 'user_id')
            ->withPivot('enrolled_at')
            ->withTimestamps();
    }

    public function notifications(): HasMany{
        return $this->hasMany(Notification::class);
    }
}
