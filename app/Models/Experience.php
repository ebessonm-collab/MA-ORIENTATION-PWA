<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Experience extends Model
{
    protected $fillable = [
        'user_id', 'title', 'description', 'type',
        'start_date', 'end_date', 'status', 'counselor_comment'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class)
            ->withPivot('level')
            ->withTimestamps();
    }

    public function statusLabel(): string
    {
        return \App\Services\StudentInsight::experienceStatusLabel($this->status);
    }

    public function statusBadgeClass(): string
    {
        return \App\Services\StudentInsight::experienceStatusClass($this->status);
    }
}
