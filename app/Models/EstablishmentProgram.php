<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EstablishmentProgram extends Model
{
    protected $fillable = [
        'establishment_id', 'name', 'level', 'domain', 'min_average',
        'series_required', 'description'
    ];

    public function establishment(): BelongsTo
    {
        return $this->belongsTo(Establishment::class);
    }

    public function scopeCompatibleWithSeries($query, ?string $series)
    {
        if (! $series) {
            return $query;
        }

        return $query->where(function ($inner) use ($series) {
            $inner->whereNull('series_required')
                ->orWhere('series_required', '')
                ->orWhere('series_required', $series)
                ->orWhere('series_required', 'like', $series.',%')
                ->orWhere('series_required', 'like', '%,'.$series.',%')
                ->orWhere('series_required', 'like', '%,'.$series)
                ->orWhere('series_required', 'like', $series.', %')
                ->orWhere('series_required', 'like', '%, '.$series.',%')
                ->orWhere('series_required', 'like', '%, '.$series);
        });
    }
}
