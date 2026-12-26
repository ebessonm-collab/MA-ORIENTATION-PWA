<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademicResultItem extends Model
{
    protected $fillable = [
        'academic_result_id',
        'subject_id',
        'coefficient',
        'grade',
        'points',
    ];

    protected $casts = [
        'coefficient' => 'decimal:1',
        'grade' => 'decimal:2',
        'points' => 'decimal:2',
    ];

    public function academicResult(): BelongsTo
    {
        return $this->belongsTo(AcademicResult::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }
}
