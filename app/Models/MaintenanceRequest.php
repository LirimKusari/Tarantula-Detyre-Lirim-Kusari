<?php

namespace App\Models;

use App\Enums\Priority;
use App\Enums\Status;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaintenanceRequest extends Model{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'priority',
        'status',
        'user_id',
        'technician_id',
        'image_path',
    ];

    protected function casts(): array{
        return [
            'priority' => Priority::class,
            'status'   => Status::class,
        ];
    }

    public function user(): BelongsTo{
        return $this->belongsTo(User::class, 'user_id');
    }

    public function technician(): BelongsTo{
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function activities(): HasMany{
        return $this->hasMany(MaintenanceActivity::class);
    }
}
