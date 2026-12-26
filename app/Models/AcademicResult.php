<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicResult extends Model
{
    protected $fillable = [
        'user_id',
        'academic_year',
        'level',
        'series_code',
        'trimester',
        'average',
        'total_coefficients',
        'status',
    ];

    protected $casts = [
        'average' => 'decimal:2',
        'total_coefficients' => 'decimal:1',
        'trimester' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(AcademicResultItem::class);
    }

    public function series()
    {
        return Series::where('code', $this->series_code)->first();
    }
}
