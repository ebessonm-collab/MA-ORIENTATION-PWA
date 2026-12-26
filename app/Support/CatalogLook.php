<?php

namespace App\Support;

class CatalogLook
{
    public static function domainBar(?string $domain): string
    {
        return match ($domain) {
            'Informatique', 'Statistique' => 'bg-navy',
            'Santé' => 'bg-emerald-500',
            'Droit' => 'bg-indigo-500',
            'Finance' => 'bg-amber-500',
            'Agronomie' => 'bg-lime-600',
            'BTP', 'Mines' => 'bg-stone-500',
            'Communication', 'Arts' => 'bg-accent',
            'Éducation' => 'bg-sky-600',
            'Logistique' => 'bg-cyan-600',
            default => 'bg-accent',
        };
    }

    public static function domainChip(?string $domain): string
    {
        return match ($domain) {
            'Informatique', 'Statistique' => 'bg-blue-50 text-navy',
            'Santé' => 'bg-emerald-50 text-emerald-800',
            'Droit' => 'bg-indigo-50 text-indigo-800',
            'Finance' => 'bg-amber-50 text-amber-800',
            'Agronomie' => 'bg-lime-50 text-lime-800',
            'BTP', 'Mines' => 'bg-stone-100 text-stone-700',
            'Communication', 'Arts' => 'bg-accent-50 text-navy',
            'Éducation' => 'bg-sky-50 text-sky-800',
            'Logistique' => 'bg-cyan-50 text-cyan-800',
            default => 'bg-slate-100 text-slate-700',
        };
    }

    public static function establishmentBadge(?string $type): string
    {
        $type = (string) $type;

        if (str_contains($type, 'Grande école')) {
            return 'bg-accent text-white';
        }

        if (str_contains(mb_strtolower($type), 'priv')) {
            return 'bg-violet-100 text-violet-800';
        }

        return 'bg-emerald-100 text-emerald-800';
    }

    public static function establishmentShortType(?string $type): string
    {
        $type = (string) $type;

        if (str_contains($type, 'Grande école')) {
            return 'Grande École';
        }

        if (str_contains(mb_strtolower($type), 'priv')) {
            return 'Privé';
        }

        if (str_contains(mb_strtolower($type), 'public') || str_contains($type, 'Université')) {
            return 'Public';
        }

        return $type !== '' ? $type : 'Établissement';
    }

    public static function scoreTone(int $score): string
    {
        if ($score >= 85) {
            return 'emerald';
        }

        if ($score >= 70) {
            return 'navy';
        }

        return 'orange';
    }

    public static function scoreBarClass(int $score): string
    {
        return match (self::scoreTone($score)) {
            'emerald' => 'bg-emerald-500',
            'navy' => 'bg-navy',
            default => 'bg-accent',
        };
    }

    public static function scoreTextClass(int $score): string
    {
        return match (self::scoreTone($score)) {
            'emerald' => 'text-emerald-700',
            'navy' => 'text-navy',
            default => 'text-accent',
        };
    }

    public static function seriesList(?string $series): array
    {
        if (! $series) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $series))));
    }
}
