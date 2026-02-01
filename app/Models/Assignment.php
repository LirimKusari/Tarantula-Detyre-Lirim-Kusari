<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assignment extends Model{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'deadline',
        'rubric',
        'course_id',
    ];

    protected function casts(): array{
        return [
            'deadline' => 'datetime',
            'rubric'   => 'array',
        ];
    }

    public function course(): BelongsTo{
        return $this->belongsTo(Course::class);
    }

    public function submissions(): HasMany{
        return $this->hasMany(Submission::class);
    }
}
