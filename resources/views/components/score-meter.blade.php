@props([
    'score' => 0,
    'size' => 'md',
])

@php
    $score = max(0, min(100, (int) $score));
    $tone = \App\Support\CatalogLook::scoreTone($score);
    $stroke = match ($tone) {
        'emerald' => '#10B981',
        'navy' => '#124680',
        default => '#EC7A00',
    };
    $box = $size === 'lg' ? 'h-24 w-24' : 'h-16 w-16';
    $text = $size === 'lg' ? 'text-lg' : 'text-sm';
@endphp

<div {{ $attributes->merge(['class' => "relative {$box} shrink-0"]) }} aria-label="{{ $score }}% de compatibilité">
    <svg viewBox="0 0 36 36" class="{{ $box }} -rotate-90">
        <circle cx="18" cy="18" r="15.5" fill="none" stroke="#E2E8F0" stroke-width="3"></circle>
        <circle
            cx="18"
            cy="18"
            r="15.5"
            fill="none"
            stroke="{{ $stroke }}"
            stroke-width="3"
            stroke-linecap="round"
            pathLength="100"
            stroke-dasharray="{{ $score }} 100"
        ></circle>
    </svg>
    <span class="absolute inset-0 flex items-center justify-center font-bold {{ $text }} {{ \App\Support\CatalogLook::scoreTextClass($score) }}">
        {{ $score }}%
    </span>
</div>
