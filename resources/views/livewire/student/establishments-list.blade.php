<div class="page-wrap">
    <x-page-hero
        image="images/feature-formations.webp"
        alt="Étudiants dans un établissement de formation"
        eyebrow="Formations"
        title="Établissements & Filières en Côte d'Ivoire"
        subtitle="Explore le catalogue national : universités, grandes écoles, formations post-BAC et métiers, puis ouvre une fiche complète pour comparer les conditions d’accès."
    >
        <span class="hero-stat"><strong>{{ $establishmentCount }}</strong> établissements</span>
        <span class="hero-stat"><strong>{{ $trainingCount }}</strong> formations</span>
        <span class="hero-stat"><strong>{{ $programCount }}</strong> filières</span>
        <span class="hero-stat"><strong>{{ $careerCount }}</strong> métiers</span>
    </x-page-hero>

    <div class="mb-5 flex flex-wrap gap-2">
        <button type="button" wire:click="setTab('formations')" class="chip {{ $tab === 'formations' ? 'chip-active' : '' }}">Formations</button>
        <button type="button" wire:click="setTab('etablissements')" class="chip {{ $tab === 'etablissements' ? 'chip-active' : '' }}">Établissements</button>
        <button type="button" wire:click="setTab('metiers')" class="chip {{ $tab === 'metiers' ? 'chip-active' : '' }}">Métiers</button>
    </div>

    <div class="filter-shell">
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-3">
            <label class="relative block xl:col-span-1">
                <span class="sr-only">Rechercher dans le catalogue</span>
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-4.3-4.3M10.5 18a7.5 7.5 0 110-15 7.5 7.5 0 010 15z"/></svg>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Nom, sigle, filière ou mot-clé..." class="w-full pl-9">
            </label>
            <select wire:model.live="city" class="w-full">
                <option value="">Toutes les villes</option>
                @foreach($cities as $c)
                    <option value="{{ $c }}">{{ $c }}</option>
                @endforeach
            </select>
            <select wire:model.live="type" class="w-full">
                <option value="">Tous les types</option>
                @foreach($types as $t)
                    <option value="{{ $t }}">{{ $t }}</option>
                @endforeach
            </select>
            <select wire:model.live="domain" class="w-full">
                <option value="">Tous les domaines</option>
                @foreach($domains as $d)
                    <option value="{{ $d }}">{{ $d }}</option>
                @endforeach
            </select>
        </div>
        <div class="mt-3 flex flex-wrap gap-2">
            @foreach(['BTS', 'Licence', 'Master', 'Ingénieur', 'Doctorat'] as $degree)
                <button type="button" wire:click="$set('level', '{{ $level === $degree ? '' : $degree }}')" class="chip {{ $level === $degree ? 'chip-active' : '' }}">{{ $degree }}</button>
            @endforeach
            @foreach($domains->take(5) as $d)
                <button type="button" wire:click="$set('domain', '{{ $domain === $d ? '' : $d }}')" class="chip {{ $domain === $d ? 'chip-active' : '' }}">{{ $d }}</button>
            @endforeach
        </div>
        <div class="mt-3 flex flex-wrap items-center justify-between gap-3 text-sm">
            <p class="text-slate-500">
                {{ $resultCount }}
                @if($tab === 'formations')
                    formation{{ $resultCount > 1 ? 's' : '' }} trouvée{{ $resultCount > 1 ? 's' : '' }}
                @elseif($tab === 'metiers')
                    métier{{ $resultCount > 1 ? 's' : '' }} trouvé{{ $resultCount > 1 ? 's' : '' }}
                @else
                    établissement{{ $resultCount > 1 ? 's' : '' }} trouvé{{ $resultCount > 1 ? 's' : '' }}
                @endif
            </p>
            <div class="flex items-center gap-3">
                @if($activeFilterCount)
                    <span class="badge-info">{{ $activeFilterCount }} filtre{{ $activeFilterCount > 1 ? 's' : '' }} actif{{ $activeFilterCount > 1 ? 's' : '' }}</span>
                    <button type="button" wire:click="resetFilters" class="text-brand font-medium">Réinitialiser les filtres</button>
                @endif
            </div>
        </div>
    </div>

    @if($tab === 'formations')
        <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-4">
            @forelse($trainings as $training)
                <article class="catalog-card flex flex-col" x-data="{ open: false }">
                    <div class="h-1.5 {{ \App\Support\CatalogLook::domainBar($training->domain) }}"></div>
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="flex flex-wrap gap-2">
                            @if($training->domain)
                                <span class="badge {{ \App\Support\CatalogLook::domainChip($training->domain) }}">{{ $training->domain }}</span>
                            @endif
                            @if($training->establishment)
                                <span class="badge {{ \App\Support\CatalogLook::establishmentBadge($training->establishment->type) }}">{{ \App\Support\CatalogLook::establishmentShortType($training->establishment->type) }}</span>
                            @endif
                            @if($training->establishment?->city)
                                <span class="meta-pill">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 21s7-5.4 7-11a7 7 0 10-14 0c0 5.6 7 11 7 11z"/><circle cx="12" cy="10" r="2.2"/></svg>
                                    {{ $training->establishment->city }}
                                </span>
                            @endif
                        </div>
                        <h2 class="mt-3 text-lg font-semibold text-navy">{{ $training->name }}</h2>
                        <p class="text-sm text-slate-500 mt-1">{{ $training->establishment?->name ?? $training->institution }}</p>
                        <div class="mt-3 flex flex-wrap gap-2">
                            @if($training->type)
                                <span class="meta-pill">{{ $training->type }}@if($training->level) · {{ $training->level }}@endif</span>
                            @endif
                            @foreach(\App\Support\CatalogLook::seriesList($training->series_required) as $serie)
                                <span class="meta-pill">Série {{ $serie }}</span>
                            @endforeach
                        </div>
                        <p class="mt-3 text-sm text-slate-600 line-clamp-3">{{ $training->description }}</p>
                        <button type="button" class="btn-secondary text-sm py-2 mt-4 self-start" @click="open = true">Voir la fiche complète</button>
                    </div>
                    <template x-teleport="body">
                        <div x-show="open" x-cloak class="fixed inset-0 z-[80] flex items-end sm:items-center justify-center p-4 bg-navy/50" @keydown.escape.window="open = false">
                            <div class="absolute inset-0" @click="open = false"></div>
                            <div class="relative w-full max-w-xl bg-white rounded-2xl border border-slate-200 shadow-xl p-6 max-h-[85vh] overflow-y-auto">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="section-kicker">Fiche formation</p>
                                        <h3 class="mt-1 text-xl font-bold text-navy">{{ $training->name }}</h3>
                                    </div>
                                    <button type="button" class="text-slate-400 hover:text-navy" @click="open = false" aria-label="Fermer">✕</button>
                                </div>
                                <p class="mt-2 text-sm text-slate-500">{{ $training->establishment?->name ?? $training->institution }} @if($training->establishment?->city) · {{ $training->establishment->city }} @endif</p>
                                <p class="mt-3 text-sm text-slate-600">{{ $training->description }}</p>
                                <div class="mt-4 grid sm:grid-cols-2 gap-3 text-sm">
                                    <p><span class="font-medium text-navy">Type :</span> {{ $training->type ?? '—' }}</p>
                                    <p><span class="font-medium text-navy">Niveau :</span> {{ $training->level ?? '—' }}</p>
                                    <p><span class="font-medium text-navy">Domaine :</span> {{ $training->domain ?? '—' }}</p>
                                    <p><span class="font-medium text-navy">Séries :</span> {{ $training->series_required ?? '—' }}</p>
                                </div>
                                @if($training->establishment)
                                    <div class="mt-4 rounded-xl bg-slate-50 p-4">
                                        <p class="font-medium text-navy">{{ $training->establishment->name }}</p>
                                        <p class="text-sm text-slate-500 mt-1">{{ $training->establishment->type }} · {{ $training->establishment->city }}</p>
                                        @if($training->establishment->description)
                                            <p class="text-sm text-slate-600 mt-2">{{ $training->establishment->description }}</p>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </template>
                </article>
            @empty
                <div class="md:col-span-2 xl:col-span-3">
                    <x-empty-state title="Aucune formation trouvée" message="Aucun parcours ne correspond à ces filtres. Réinitialise la recherche pour revoir le catalogue.">
                        <button type="button" wire:click="resetFilters" class="btn-secondary mt-4">Réinitialiser les filtres</button>
                    </x-empty-state>
                </div>
            @endforelse
        </div>
        <div class="mt-6">{{ $trainings->links() }}</div>
    @elseif($tab === 'metiers')
        <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-4">
            @forelse($careers as $career)
                <article class="catalog-card" x-data="{ open: false }">
                    <div class="h-1.5 {{ \App\Support\CatalogLook::domainBar($career->domain) }}"></div>
                    <div class="p-5">
                        <div class="flex items-start justify-between gap-3">
                            <h2 class="text-lg font-semibold text-navy">{{ $career->name }}</h2>
                            @if($career->domain)
                                <span class="badge {{ \App\Support\CatalogLook::domainChip($career->domain) }}">{{ $career->domain }}</span>
                            @endif
                        </div>
                        <p class="text-sm text-slate-600 mt-2 line-clamp-3">{{ $career->description }}</p>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <span class="meta-pill">{{ $career->level_required ?? 'Niveau variable' }}</span>
                            @foreach(\App\Support\CatalogLook::seriesList($career->series_recommended) as $serie)
                                <span class="meta-pill">Série {{ $serie }}</span>
                            @endforeach
                        </div>
                        <button type="button" class="btn-secondary text-sm py-2 mt-4" @click="open = true">Voir la fiche complète</button>
                    </div>
                    <template x-teleport="body">
                        <div x-show="open" x-cloak class="fixed inset-0 z-[80] flex items-end sm:items-center justify-center p-4 bg-navy/50" @keydown.escape.window="open = false">
                            <div class="absolute inset-0" @click="open = false"></div>
                            <div class="relative w-full max-w-xl bg-white rounded-2xl border border-slate-200 shadow-xl p-6 max-h-[85vh] overflow-y-auto">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="section-kicker">Fiche métier</p>
                                        <h3 class="mt-1 text-xl font-bold text-navy">{{ $career->name }}</h3>
                                    </div>
                                    <button type="button" class="text-slate-400 hover:text-navy" @click="open = false" aria-label="Fermer">✕</button>
                                </div>
                                <p class="mt-3 text-sm text-slate-600">{{ $career->description }}</p>
                                @if($career->skills)
                                    <p class="text-sm text-slate-600 mt-3"><span class="font-medium text-navy">Compétences clés :</span> {{ $career->skills }}</p>
                                @endif
                                @if($career->outlook)
                                    <p class="text-sm text-slate-600 mt-2"><span class="font-medium text-navy">Perspectives :</span> {{ $career->outlook }}</p>
                                @endif
                            </div>
                        </div>
                    </template>
                </article>
            @empty
                <div class="md:col-span-2 xl:col-span-3">
                    <x-empty-state title="Aucun métier trouvé">
                        <button type="button" wire:click="resetFilters" class="btn-secondary mt-4">Réinitialiser les filtres</button>
                    </x-empty-state>
                </div>
            @endforelse
        </div>
        <div class="mt-6">{{ $careers->links() }}</div>
    @else
        <div class="grid md:grid-cols-2 gap-4">
            @forelse($establishments as $est)
                <article class="catalog-card" x-data="{ open: false }">
                    <div class="h-1.5 {{ str_contains((string) $est->type, 'Grande école') ? 'bg-accent' : (str_contains(mb_strtolower((string) $est->type), 'priv') ? 'bg-violet-500' : 'bg-navy') }}"></div>
                    <div class="p-5">
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                            <div>
                                <h2 class="text-xl font-semibold text-navy">{{ $est->name }}</h2>
                                <p class="text-sm text-slate-500 mt-1">
                                    {{ $est->city }}@if($est->region) · {{ $est->region }}@endif
                                </p>
                            </div>
                            @if($est->acronym)
                                <span class="badge-info">{{ $est->acronym }}</span>
                            @endif
                        </div>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <span class="badge {{ \App\Support\CatalogLook::establishmentBadge($est->type) }}">{{ \App\Support\CatalogLook::establishmentShortType($est->type) }}</span>
                            <span class="meta-pill">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 21s7-5.4 7-11a7 7 0 10-14 0c0 5.6 7 11 7 11z"/><circle cx="12" cy="10" r="2.2"/></svg>
                                {{ $est->city }}
                            </span>
                            <span class="meta-pill">{{ $est->programs->count() }} filière{{ $est->programs->count() > 1 ? 's' : '' }}</span>
                        </div>
                        @if($est->description)
                            <p class="text-sm text-slate-600 mt-3 line-clamp-3">{{ $est->description }}</p>
                        @endif
                        <div class="mt-4 space-y-2">
                            @forelse($est->programs->take(3) as $prog)
                                <div class="rounded-xl bg-slate-50 px-3 py-2">
                                    <div class="flex flex-col sm:flex-row sm:justify-between gap-1 text-sm">
                                        <span class="font-medium text-navy">{{ $prog->name }} ({{ $prog->level }})</span>
                                        <span class="text-slate-500">Moy. min. {{ $prog->min_average ?? '—' }}</span>
                                    </div>
                                    @if($prog->domain)
                                        <p class="text-xs text-accent mt-1">{{ $prog->domain }}</p>
                                    @endif
                                </div>
                            @empty
                                <p class="text-sm text-slate-500">Aucune filière ne correspond au filtre actuel.</p>
                            @endforelse
                        </div>
                        <div class="mt-4 flex flex-wrap gap-3">
                            <button type="button" class="btn-secondary text-sm py-2" @click="open = true">Voir la fiche complète</button>
                            @if($est->website)
                                <a href="{{ $est->website }}" target="_blank" rel="noopener noreferrer" class="text-sm text-brand font-medium self-center">Site officiel →</a>
                            @endif
                        </div>
                    </div>
                    <template x-teleport="body">
                        <div x-show="open" x-cloak class="fixed inset-0 z-[80] flex items-end sm:items-center justify-center p-4 bg-navy/50" @keydown.escape.window="open = false">
                            <div class="absolute inset-0" @click="open = false"></div>
                            <div class="relative w-full max-w-2xl bg-white rounded-2xl border border-slate-200 shadow-xl p-6 max-h-[85vh] overflow-y-auto">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="section-kicker">Fiche établissement</p>
                                        <h3 class="mt-1 text-xl font-bold text-navy">{{ $est->name }}</h3>
                                    </div>
                                    <button type="button" class="text-slate-400 hover:text-navy" @click="open = false" aria-label="Fermer">✕</button>
                                </div>
                                <p class="mt-2 text-sm text-slate-500">{{ $est->city }}@if($est->region) · {{ $est->region }}@endif — {{ $est->type }}</p>
                                @if($est->description)
                                    <p class="mt-3 text-sm text-slate-600">{{ $est->description }}</p>
                                @endif
                                <div class="mt-4 space-y-3">
                                    @foreach($est->programs as $prog)
                                        <div class="border-t border-slate-100 pt-3">
                                            <div class="flex flex-col sm:flex-row sm:justify-between gap-1 text-sm">
                                                <span class="font-medium text-navy">{{ $prog->name }} ({{ $prog->level }})</span>
                                                <span class="text-slate-500">Moy. min. {{ $prog->min_average ?? '—' }} · Séries {{ $prog->series_required ?? '—' }}</span>
                                            </div>
                                            @if($prog->description)
                                                <p class="text-sm text-slate-600 mt-1">{{ $prog->description }}</p>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </template>
                </article>
            @empty
                <div class="md:col-span-2">
                    <x-empty-state title="Aucun établissement trouvé" message="Aucun établissement trouvé.">
                        <button type="button" wire:click="resetFilters" class="btn-secondary mt-4">Réinitialiser les filtres</button>
                    </x-empty-state>
                </div>
            @endforelse
        </div>
        <div class="mt-6">
            {{ $establishments->links() }}
        </div>
    @endif
</div>
