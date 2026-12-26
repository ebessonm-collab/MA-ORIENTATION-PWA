<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Establishment extends Model
{
    protected $fillable = ['name', 'acronym', 'city', 'type', 'region', 'description', 'website'];

    public function programs(): HasMany
    {
        return $this->hasMany(EstablishmentProgram::class);
    }
}
