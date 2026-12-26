<div class="page-wrap">
    <x-page-hero
        image="images/feature-accompagnement.webp"
        alt="Accompagnement et ressources d'orientation"
        eyebrow="Ressources"
        title="Ressources et opportunités"
        subtitle="Ressources & Opportunités — Bourses, concours, stages et guides d'orientation en Côte d'Ivoire."
    >
        <span class="hero-stat"><strong>{{ $resources->total() }}</strong> résultats affichés</span>
        <span class="hero-stat"><strong>{{ $kindCounts['bourses'] }}</strong> bourses</span>
        <span class="hero-stat"><strong>{{ $kindCounts['concours'] }}</strong> concours</span>
        <span class="hero-stat"><strong>{{ $kindCounts['stages'] }}</strong> stages</span>
        <span class="hero-stat"><strong>{{ $kindCounts['guides'] }}</strong> guides</span>
    </x-page-hero>

    <div class="filter-shell">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <label class="relative block md:col-span-1">
                <span class="sr-only">Rechercher une opportunité</span>
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-4.3-4.3M10.5 18a7.5 7.5 0 110-15 7.5 7.5 0 010 15z"/></svg>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Rechercher une opportunité..." class="w-full pl-9">
            </label>
            <select wire:model.live="category" class="w-full">
                <option value="">Toutes les catégories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}">{{ (new \App\Models\Resource(['category' => $cat]))->categoryLabel() }}</option>
                @endforeach
            </select>
            <select wire:model.live="type" class="w-full">
                <option value="">Tous les types</option>
                <option value="link">Lien</option>
                <option value="article">Article</option>
                <option value="document">Document</option>
                <option value="video">Vidéo</option>
            </select>
        </div>
        <div class="mt-3 flex flex-wrap gap-2">
            <button type="button" wire:click="$set('kind', '')" class="chip {{ $kind === '' ? 'chip-active' : '' }}">Tout</button>
            <button type="button" wire:click="setKind('bourses')" class="chip {{ $kind === 'bourses' ? 'chip-active' : '' }}">Bourses</button>
            <button type="button" wire:click="setKind('concours')" class="chip {{ $kind === 'concours' ? 'chip-active' : '' }}">Concours</button>
            <button type="button" wire:click="setKind('stages')" class="chip {{ $kind === 'stages' ? 'chip-active' : '' }}">Stages</button>
            <button type="button" wire:click="setKind('guides')" class="chip {{ $kind === 'guides' ? 'chip-active' : '' }}">Guides</button>
        </div>
        <div class="mt-3 flex flex-wrap items-center justify-between gap-3 text-sm">
            <p class="text-slate-500">{{ $resources->total() }} ressource{{ $resources->total() > 1 ? 's' : '' }}</p>
            <div class="flex items-center gap-3">
                @if($activeFilterCount)
                    <span class="badge-info">{{ $activeFilterCount }} filtre{{ $activeFilterCount > 1 ? 's' : '' }} actif{{ $activeFilterCount > 1 ? 's' : '' }}</span>
                    <button type="button" wire:click="resetFilters" class="text-brand font-medium">Réinitialiser les filtres</button>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse($resources as $resource)
            <article class="catalog-card flex flex-col" x-data="{ open: false }">
                <div class="h-1.5 {{ $resource->kindAccentClass() }}"></div>
                <div class="p-5 flex-1 flex flex-col">
                    <div class="flex items-start gap-3">
                        <div class="h-11 w-11 rounded-2xl bg-slate-50 text-navy flex items-center justify-center shrink-0">
                            @if($resource->opportunityKind() === 'bourses')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 14l9-5-9-5-9 5 9 5zM12 14l6.16-3.422A12.083 12.083 0 0121 12.5c0 3.866-4.03 7-9 7s-9-3.134-9-7c0-.538.214-1.055.84-1.922L12 14z"/></svg>
                            @elseif($resource->opportunityKind() === 'concours')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 21h8M12 17v4M7 4h10v5a5 5 0 01-10 0V4z"/></svg>
                            @elseif($resource->opportunityKind() === 'stages')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            @else
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 19.5A2.5 2.5 0 016.5 17H20M4 4.5A2.5 2.5 0 016.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15z"/></svg>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <div class="flex flex-wrap gap-2">
                                <span class="badge {{ $resource->kindBadgeClass() }}">{{ $resource->opportunityKindLabel() }}</span>
                                <span class="badge {{ $resource->type === 'video' ? 'bg-rose-100 text-rose-700' : ($resource->type === 'link' ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-700') }}">
                                    {{ $resource->typeLabel() }}
                                </span>
                                @if($resource->category)
                                    <span class="badge-info">{{ $resource->categoryLabel() }}</span>
                                @endif
                            </div>
                            <h3 class="font-semibold text-lg text-navy mt-2">{{ $resource->title }}</h3>
                        </div>
                    </div>
                    <p class="text-slate-500 text-sm mt-3 line-clamp-3">{{ $resource->description }}</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span class="meta-pill">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3M5 11h14M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Calendrier officiel à vérifier
                        </span>
                        <span class="meta-pill">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 21h18M5 21V8l7-4 7 4v13M9 21v-6h6v6"/></svg>
                            {{ $resource->organizerLabel() }}
                        </span>
                    </div>
                    <div class="mt-4 flex flex-wrap gap-3 mt-auto pt-4">
                        <button type="button" class="btn-secondary text-sm py-2" @click="open = true">Voir les détails</button>
                        @if($resource->url)
                            <a href="{{ $resource->url }}" target="_blank" rel="noopener noreferrer" class="btn-primary text-sm py-2">
                                Consulter la ressource
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14 5h5v5M19 5l-9 9M10 5H6a1 1 0 00-1 1v12a1 1 0 001 1h12a1 1 0 001-1v-4"/></svg>
                            </a>
                        @endif
                    </div>
                </div>
                <template x-teleport="body">
                    <div x-show="open" x-cloak class="fixed inset-0 z-[80] flex items-end sm:items-center justify-center p-4 bg-navy/50" @keydown.escape.window="open = false">
                        <div class="absolute inset-0" @click="open = false"></div>
                        <div class="relative w-full max-w-lg bg-white rounded-2xl border border-slate-200 shadow-xl p-6 max-h-[85vh] overflow-y-auto">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="section-kicker">{{ $resource->opportunityKindLabel() }}</p>
                                    <h3 class="mt-1 text-xl font-bold text-navy">{{ $resource->title }}</h3>
                                </div>
                                <button type="button" class="text-slate-400 hover:text-navy" @click="open = false" aria-label="Fermer">✕</button>
                            </div>
                            <p class="mt-3 text-sm text-slate-600">{{ $resource->description }}</p>
                            <p class="mt-3 text-sm text-slate-500">Organisateur : {{ $resource->organizerLabel() }}</p>
                            @if($resource->url)
                                <a href="{{ $resource->url }}" target="_blank" rel="noopener noreferrer" class="btn-accent mt-5">Consulter la ressource</a>
                            @endif
                        </div>
                    </div>
                </template>
            </article>
        @empty
            <div class="col-span-full">
                <x-empty-state title="Aucune ressource disponible" message="Aucune ressource disponible pour le moment.">
                    <button type="button" wire:click="resetFilters" class="btn-secondary mt-4">Réinitialiser les filtres</button>
                </x-empty-state>
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $resources->links() }}
    </div>
</div>
