<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrientationSession extends Model
{
    protected $fillable = [
        'counselor_id',
        'student_id',
        'scheduled_at',
        'subject',
        'notes',
        'status',
        'completed_at',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function counselor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'counselor_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'completed' => 'Terminée',
            'cancelled' => 'Annulée',
            default => 'Planifiée',
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'completed' => 'badge-success',
            'cancelled' => 'badge-danger',
            default => 'badge-warning',
        };
    }
}
