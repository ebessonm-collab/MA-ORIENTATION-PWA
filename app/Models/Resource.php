<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Resource extends Model
{
    protected $fillable = [
        'title',
        'description',
        'type',
        'category',
        'url',
        'file_path',
        'is_published',
        'created_by',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'link' => 'Lien',
            'article' => 'Article',
            'document' => 'Document',
            'video' => 'Vidéo',
            default => ucfirst((string) $this->type),
        };
    }

    public function categoryLabel(): string
    {
        return match ($this->category) {
            'orientation' => 'Orientation',
            'metier' => 'Métier',
            'formation' => 'Formation',
            'competence' => 'Compétence',
            'opportunite' => 'Opportunité',
            'autre' => 'Autre',
            default => ucfirst((string) $this->category),
        };
    }
}
