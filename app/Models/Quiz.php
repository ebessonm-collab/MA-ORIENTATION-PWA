<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    protected $fillable = ['title', 'description', 'subject', 'level', 'duration_minutes'];

    public function questions(): HasMany
    {
        return $this->hasMany(QuizQuestion::class);
    }
}
