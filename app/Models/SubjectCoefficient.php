<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubjectCoefficient extends Model
{
    protected $fillable = [
        'series_id',
        'subject_id',
        'level',
        'coefficient',
        'is_optional',
    ];

    protected $casts = [
        'coefficient' => 'decimal:1',
        'is_optional' => 'boolean',
    ];

    public function series(): BelongsTo
    {
        return $this->belongsTo(Series::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }
}
