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

    public function opportunityKind(): string
    {
        $haystack = mb_strtolower(trim($this->title.' '.$this->description));

        if (str_contains($haystack, 'bourse')) {
            return 'bourses';
        }

        if (str_contains($haystack, 'concours')) {
            return 'concours';
        }

        if (str_contains($haystack, 'stage')) {
            return 'stages';
        }

        if (
            in_array($this->category, ['orientation', 'formation', 'competence'], true)
            || str_contains($haystack, 'guide')
            || str_contains($haystack, 'orientation')
            || str_contains($haystack, 'atelier')
            || str_contains($haystack, 'salon')
            || str_contains($haystack, 'portes ouvertes')
        ) {
            return 'guides';
        }

        return 'autres';
    }

    public function opportunityKindLabel(): string
    {
        return match ($this->opportunityKind()) {
            'bourses' => 'Bourse',
            'concours' => 'Concours',
            'stages' => 'Stage',
            'guides' => 'Guide',
            default => $this->categoryLabel(),
        };
    }

    public function organizerLabel(): string
    {
        $haystack = $this->title.' '.$this->description;
        $organizers = [
            'Campus France' => 'Campus France',
            'INP-HB' => 'INP-HB',
            'ESATIC' => 'ESATIC',
            'ENSEA' => 'ENSEA',
            'INFAS' => 'INFAS',
            'ARSTM' => 'ARSTM',
            'UVCI' => 'UVCI',
            'UFHB' => 'UFHB',
            'UNA' => 'UNA',
            'MESRS' => 'MESRS',
            'UEMOA' => 'UEMOA',
            'Orange' => 'Orange Digital Center',
            'MTN' => 'MTN',
            'BAD' => 'Banque africaine de développement',
            'ENA' => 'ENA',
            'ENS' => 'ENS d\'Abidjan',
        ];

        foreach ($organizers as $needle => $label) {
            if (str_contains($haystack, $needle)) {
                return $label;
            }
        }

        return 'Côte d\'Ivoire';
    }

    public function kindAccentClass(): string
    {
        return match ($this->opportunityKind()) {
            'bourses' => 'bg-amber-500',
            'concours' => 'bg-navy',
            'stages' => 'bg-emerald-500',
            'guides' => 'bg-accent',
            default => 'bg-slate-400',
        };
    }

    public function kindBadgeClass(): string
    {
        return match ($this->opportunityKind()) {
            'bourses' => 'bg-amber-50 text-amber-800',
            'concours' => 'bg-blue-50 text-navy',
            'stages' => 'bg-emerald-50 text-emerald-800',
            'guides' => 'bg-accent-50 text-navy',
            default => 'bg-slate-100 text-slate-700',
        };
    }
}
