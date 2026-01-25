<?php

namespace App\Models;

use App\Enums\ActivityAction;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceActivity extends Model{
    use HasFactory;

    public    $timestamps = false;
    protected $fillable   = [
        'maintenance_request_id',
        'action',
        'metadata',
        'created_at',
    ];

    protected function casts(): array{
        return [
            'action'     => ActivityAction::class,
            'metadata'   => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function maintenanceRequest(): BelongsTo{
        return $this->belongsTo(MaintenanceRequest::class);
    }
}
