<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Establishment extends Model
{
    protected $fillable = ['name', 'city', 'type', 'region', 'description'];

    public function programs(): HasMany
    {
        return $this->hasMany(EstablishmentProgram::class);
    }
}
