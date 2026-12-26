<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Series extends Model
{
    protected $fillable = [
        'code',
        'name',
        'stream',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function coefficients(): HasMany
    {
        return $this->hasMany(SubjectCoefficient::class);
    }

    public function coefficientsForLevel(string $level)
    {
        return $this->coefficients()->where('level', $level)->with('subject');
    }
}
