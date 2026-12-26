@props([
    'title' => 'Aucun résultat',
    'message' => 'Élargis ta recherche ou réinitialise les filtres pour explorer à nouveau le catalogue.',
])

<div {{ $attributes->merge(['class' => 'catalog-card p-10 text-center']) }}>
    <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-accent-50 text-accent">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-4.3-4.3M10.5 18a7.5 7.5 0 110-15 7.5 7.5 0 010 15z"/>
        </svg>
    </div>
    <h3 class="text-lg font-semibold text-navy">{{ $title }}</h3>
    <p class="mt-2 text-sm text-slate-500 max-w-md mx-auto">{{ $message }}</p>
    {{ $slot }}
</div>
