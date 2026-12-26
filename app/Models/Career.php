<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Career extends Model
{
    protected $fillable = [
        'name', 'description', 'domain', 'level_required',
        'series_recommended', 'skills', 'outlook',
    ];
}
