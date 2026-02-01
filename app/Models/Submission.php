<?php

namespace App\Models;

use App\Enums\SubmissionStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Submission extends Model{
    protected $fillable = [
        'assignment_id',
        'user_id',
        'status',
        'grade',
        'feedback',
        'file_path',
        'submitted_at',
        'graded_at',
    ];

    protected function casts(): array{
        return [
            'status'       => SubmissionStatus::class,
            'grade'        => 'decimal:2',
            'submitted_at' => 'datetime',
            'graded_at'    => 'datetime',
        ];
    }

    public function assignment(): BelongsTo{
        return $this->belongsTo(Assignment::class);
    }

    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }
}
