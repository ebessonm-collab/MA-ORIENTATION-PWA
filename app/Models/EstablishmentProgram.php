<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EstablishmentProgram extends Model
{
    protected $fillable = [
        'establishment_id', 'name', 'level', 'min_average',
        'series_required', 'description'
    ];

    public function establishment(): BelongsTo
    {
        return $this->belongsTo(Establishment::class);
    }
}
