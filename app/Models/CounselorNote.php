<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CounselorNote extends Model
{
    protected $fillable = [
        'counselor_id',
        'student_id',
        'body',
        'visible_to_parent',
    ];

    protected $casts = [
        'visible_to_parent' => 'boolean',
    ];

    public function counselor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'counselor_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
