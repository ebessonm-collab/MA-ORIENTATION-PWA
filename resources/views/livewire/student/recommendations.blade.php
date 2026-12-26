<div class="page-wrap">
    <x-page-hero
        image="images/feature-metiers.webp"
        alt="Professionnel explorant des pistes de métiers et de formations"
        eyebrow="Métiers et formations"
        title="Recommandations indicatives"
        subtitle="Ces suggestions sont basées sur ton profil actuel. Elles ne constituent pas une décision d’admission ni une garantie. Vérifie toujours les conditions officielles auprès des établissements."
    >
        <span class="hero-stat"><strong>{{ $recommendationCount }}</strong> pistes personnalisées</span>
        <span class="hero-stat"><strong>{{ $topScore ?: '—' }}{{ $topScore ? '%' : '' }}</strong> meilleure correspondance</span>
        <span class="hero-stat">Série <strong>{{ $series ?? '—' }}</strong></span>
        <span class="hero-stat">Moyenne <strong>{{ $lastResult ? $average.'/20' : '—' }}</strong></span>
    </x-page-hero>

    @if($lastResult)
        <div class="mb-6 grid grid-cols-1 sm:grid-cols-3 gap-3">
            <article class="catalog-card p-4">
                <p class="text-xs uppercase tracking-wider text-slate-400 font-semibold">Série</p>
                <p class="mt-1 text-xl font-bold text-navy">{{ $series ?? 'Non renseignée' }}</p>
            </article>
            <article class="catalog-card p-4">
                <p class="text-xs uppercase tracking-wider text-slate-400 font-semibold">Moyenne récente</p>
                <p class="mt-1 text-xl font-bold text-navy">{{ $average }}/20</p>
            </article>
            <article class="catalog-card p-4">
                <p class="text-xs uppercase tracking-wider text-slate-400 font-semibold">Année de référence</p>
                <p class="mt-1 text-xl font-bold text-navy">{{ $lastResult->academic_year }}</p>
            </article>
        </div>
    @else
        <div class="catalog-card p-5 mb-6">
            <p class="text-slate-600">Saisis d'abord tes résultats pour obtenir des recommandations plus précises. En attendant, tu peux explorer le catalogue des formations et des métiers.</p>
            <a href="{{ route('student.results') }}" class="btn-accent mt-4">Saisir mes résultats</a>
        </div>
    @endif

    @if($featured)
        <section class="catalog-card mb-8 overflow-hidden">
            <div class="h-1.5 {{ \App\Support\CatalogLook::domainBar($featured->domain) }}"></div>
            <div class="p-5 sm:p-6 grid lg:grid-cols-[1fr_auto] gap-6 items-center">
                <div>
                    <p class="section-kicker">Meilleure correspondance pour ton profil</p>
                    <div class="mt-2 flex flex-wrap items-center gap-2">
                        <span class="badge bg-navy text-white">#1</span>
                        @if($featured->domain)
                            <span class="badge {{ \App\Support\CatalogLook::domainChip($featured->domain) }}">{{ $featured->domain }}</span>
                        @endif
                        <span class="badge-info">{{ $featuredKind === 'career' ? 'Métier' : 'Filière' }}</span>
                    </div>
                    <h2 class="mt-3 text-2xl font-bold text-navy">{{ $featured->name }}</h2>
                    @if($featuredKind === 'formation')
                        <p class="mt-1 text-sm text-slate-500">{{ $featured->establishment?->name }} · {{ $featured->establishment?->city }} · {{ $featured->level }}</p>
                    @else
                        <p class="mt-1 text-sm text-slate-500">{{ $featured->level_required ?? 'Niveau variable' }} · Séries {{ $featured->series_recommended ?? '—' }}</p>
                    @endif
                    <p class="mt-3 text-sm text-slate-600">{{ $featured->description }}</p>
                    <ul class="mt-4 space-y-1.5">
                        @foreach($featured->match_reasons ?? [] as $reason)
                            <li class="flex items-start gap-2 text-sm text-slate-600">
                                <span class="mt-1 h-1.5 w-1.5 rounded-full bg-accent shrink-0"></span>
                                <span>{{ $reason }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-5 flex flex-wrap gap-3">
                        <a href="{{ route('student.establishments') }}" class="btn-accent">Explorer le catalogue</a>
                        <a href="{{ route('student.resources') }}" class="btn-secondary">Voir les opportunités</a>
                    </div>
                </div>
                <div class="flex flex-col items-center gap-2">
                    <x-score-meter :score="$featured->match_score ?? 0" size="lg" />
                    <p class="text-sm font-medium {{ \App\Support\CatalogLook::scoreTextClass((int) ($featured->match_score ?? 0)) }}">
                        {{ $featured->match_score ?? 0 }}% de compatibilité
                    </p>
                </div>
            </div>
        </section>
    @endif

    <div class="mb-5 flex flex-wrap gap-2">
        <button type="button" wire:click="setTab('toutes')" class="chip {{ $tab === 'toutes' ? 'chip-active' : '' }}">Toutes</button>
        <button type="button" wire:click="setTab('formations')" class="chip {{ $tab === 'formations' ? 'chip-active' : '' }}">Filières & Formations</button>
        <button type="button" wire:click="setTab('metiers')" class="chip {{ $tab === 'metiers' ? 'chip-active' : '' }}">Métiers</button>
    </div>

    @if($tab !== 'metiers')
        <div class="flex items-end justify-between gap-3 mb-3">
            <h2 class="text-xl font-semibold text-navy">Formations potentiellement compatibles</h2>
            <p class="text-sm text-slate-500">{{ $formations->total() }} formation{{ $formations->total() > 1 ? 's' : '' }} · {{ $trainingCount }} parcours référencés</p>
        </div>

        <div class="filter-shell">
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-3">
                <label class="relative block">
                    <span class="sr-only">Rechercher une formation</span>
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-4.3-4.3M10.5 18a7.5 7.5 0 110-15 7.5 7.5 0 010 15z"/></svg>
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Rechercher une formation..." class="w-full pl-9">
                </label>
                <select wire:model.live="domain" class="w-full">
                    <option value="">Tous les domaines</option>
                    @foreach($domains as $d)
                        <option value="{{ $d }}">{{ $d }}</option>
                    @endforeach
                </select>
                <select wire:model.live="city" class="w-full">
                    <option value="">Toutes les villes</option>
                    @foreach($cities as $c)
                        <option value="{{ $c }}">{{ $c }}</option>
                    @endforeach
                </select>
                <select wire:model.live="level" class="w-full">
                    <option value="">Tous les niveaux</option>
                    @foreach($levels as $lvl)
                        <option value="{{ $lvl }}">{{ $lvl }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap gap-2">
                    @foreach($domains->take(6) as $d)
                        <button type="button" wire:click="$set('domain', '{{ $d }}')" class="chip {{ $domain === $d ? 'chip-active' : '' }}">{{ $d }}</button>
                    @endforeach
                </div>
                <div class="flex items-center gap-3 text-sm">
                    @if($formationFilterCount)
                        <span class="badge-info">{{ $formationFilterCount }} filtre{{ $formationFilterCount > 1 ? 's' : '' }} actif{{ $formationFilterCount > 1 ? 's' : '' }}</span>
                        <button type="button" wire:click="resetFormationFilters" class="text-brand font-medium">Réinitialiser les filtres</button>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-4 mb-4">
            @forelse($formations as $index => $prog)
                @php $score = (int) ($prog->match_score ?? 0); @endphp
                <article class="catalog-card" x-data="{ open: false }">
                    <div class="h-1.5 {{ \App\Support\CatalogLook::domainBar($prog->domain) }}"></div>
                    <div class="p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="badge bg-navy text-white">#{{ $formations->firstItem() + $index }}</span>
                                    @if($prog->domain)
                                        <span class="badge {{ \App\Support\CatalogLook::domainChip($prog->domain) }}">{{ $prog->domain }}</span>
                                    @endif
                                </div>
                                <h3 class="mt-2 font-semibold text-navy">{{ $prog->name }}</h3>
                                <p class="text-sm text-slate-500">{{ $prog->establishment->name }} — {{ $prog->establishment->city }}</p>
                            </div>
                            <span class="text-sm font-bold {{ \App\Support\CatalogLook::scoreTextClass($score) }}">{{ $score }}%</span>
                        </div>
                        <div class="mt-3 score-track">
                            <div class="h-full rounded-full {{ \App\Support\CatalogLook::scoreBarClass($score) }}" style="width: {{ $score }}%"></div>
                        </div>
                        <p class="mt-2 text-xs {{ \App\Support\CatalogLook::scoreTextClass($score) }}">{{ $score }}% de compatibilité</p>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <span class="meta-pill">{{ $prog->level }}</span>
                            @foreach(\App\Support\CatalogLook::seriesList($prog->series_required) as $serie)
                                <span class="meta-pill">Série {{ $serie }}</span>
                            @endforeach
                        </div>
                        <p class="text-sm text-brand mt-3">
                            Correspondance indicative : moyenne ≥ {{ $prog->min_average ?? '—' }}
                            @if($series) et série {{ $series }} @endif
                        </p>
                        <p class="text-xs text-slate-400 mt-2">À vérifier auprès de l’établissement (conditions officielles de l’année en cours).</p>
                        <div class="mt-4 flex flex-wrap gap-3">
                            <button type="button" class="btn-secondary text-sm py-2" @click="open = true">Voir les détails</button>
                            <a href="{{ route('student.establishments') }}" class="text-sm font-medium text-brand self-center">Voir l’établissement →</a>
                        </div>
                    </div>
                    <template x-teleport="body">
                        <div x-show="open" x-cloak class="fixed inset-0 z-[80] flex items-end sm:items-center justify-center p-4 bg-navy/50" @keydown.escape.window="open = false">
                            <div class="absolute inset-0" @click="open = false"></div>
                            <div class="relative w-full max-w-lg bg-white rounded-2xl border border-slate-200 shadow-xl p-6 max-h-[85vh] overflow-y-auto">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="section-kicker">Fiche formation</p>
                                        <h3 class="mt-1 text-xl font-bold text-navy">{{ $prog->name }}</h3>
                                    </div>
                                    <button type="button" class="text-slate-400 hover:text-navy" @click="open = false" aria-label="Fermer">✕</button>
                                </div>
                                <p class="mt-2 text-sm text-slate-500">{{ $prog->establishment->name }} · {{ $prog->establishment->city }}</p>
                                @if($prog->description)
                                    <p class="mt-3 text-sm text-slate-600">{{ $prog->description }}</p>
                                @endif
                                <ul class="mt-4 space-y-1.5">
                                    @foreach($prog->match_reasons ?? [] as $reason)
                                        <li class="text-sm text-slate-600">• {{ $reason }}</li>
                                    @endforeach
                                </ul>
                                <p class="mt-4 text-xs text-slate-400">Suggestion indicative, à confirmer avec les conditions officielles de l’année en cours.</p>
                            </div>
                        </div>
                    </template>
                </article>
            @empty
                <div class="md:col-span-2">
                    <x-empty-state title="Aucune formation compatible" message="Aucune formation ne correspond encore aux critères indicatifs. Continue à enrichir ton profil ou élargis les filtres.">
                        <button type="button" wire:click="resetFormationFilters" class="btn-secondary mt-4">Réinitialiser les filtres</button>
                    </x-empty-state>
                </div>
            @endforelse
        </div>
        <div class="mb-8">{{ $formations->links() }}</div>
    @endif

    @if($tab !== 'formations')
        <h2 class="text-xl font-semibold text-navy mb-3">Métiers à explorer</h2>
        <div class="filter-shell">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <label class="relative block">
                    <span class="sr-only">Rechercher un métier</span>
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-4.3-4.3M10.5 18a7.5 7.5 0 110-15 7.5 7.5 0 010 15z"/></svg>
                    <input type="text" wire:model.live.debounce.300ms="careerSearch" placeholder="Rechercher un métier..." class="w-full pl-9">
                </label>
                <select wire:model.live="careerDomain" class="w-full">
                    <option value="">Tous les domaines</option>
                    @foreach($careerDomains as $d)
                        <option value="{{ $d }}">{{ $d }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap gap-2">
                    @foreach($careerDomains->take(6) as $d)
                        <button type="button" wire:click="$set('careerDomain', '{{ $d }}')" class="chip {{ $careerDomain === $d ? 'chip-active' : '' }}">{{ $d }}</button>
                    @endforeach
                </div>
                <div class="flex items-center gap-3 text-sm">
                    <p class="text-slate-500">{{ $careers->total() }} métier{{ $careers->total() > 1 ? 's' : '' }}</p>
                    @if($careerFilterCount)
                        <span class="badge-info">{{ $careerFilterCount }} filtre{{ $careerFilterCount > 1 ? 's' : '' }} actif{{ $careerFilterCount > 1 ? 's' : '' }}</span>
                        <button type="button" wire:click="resetCareerFilters" class="text-brand font-medium">Réinitialiser les filtres</button>
                    @endif
                </div>
            </div>
        </div>
        <div class="grid md:grid-cols-2 gap-4">
            @forelse($careers as $index => $career)
                @php $score = (int) ($career->match_score ?? 0); @endphp
                <article class="catalog-card" x-data="{ open: false }">
                    <div class="h-1.5 {{ \App\Support\CatalogLook::domainBar($career->domain) }}"></div>
                    <div class="p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="badge bg-navy text-white">#{{ $careers->firstItem() + $index }}</span>
                                    @if($career->domain)
                                        <span class="badge {{ \App\Support\CatalogLook::domainChip($career->domain) }}">{{ $career->domain }}</span>
                                    @endif
                                </div>
                                <h3 class="mt-2 font-semibold text-navy">{{ $career->name }}</h3>
                            </div>
                            <span class="text-sm font-bold {{ \App\Support\CatalogLook::scoreTextClass($score) }}">{{ $score }}%</span>
                        </div>
                        <div class="mt-3 score-track">
                            <div class="h-full rounded-full {{ \App\Support\CatalogLook::scoreBarClass($score) }}" style="width: {{ $score }}%"></div>
                        </div>
                        <p class="text-sm text-slate-600 mt-3 line-clamp-3">{{ $career->description }}</p>
                        <p class="text-xs text-slate-500 mt-2">Niveau : {{ $career->level_required ?? '—' }} · Séries conseillées : {{ $career->series_recommended ?? '—' }}</p>
                        <p class="text-xs text-slate-400 mt-2">Suggestion indicative basée sur les métiers fréquents en Côte d’Ivoire.</p>
                        <button type="button" class="btn-secondary text-sm py-2 mt-4" @click="open = true">Voir les détails</button>
                    </div>
                    <template x-teleport="body">
                        <div x-show="open" x-cloak class="fixed inset-0 z-[80] flex items-end sm:items-center justify-center p-4 bg-navy/50" @keydown.escape.window="open = false">
                            <div class="absolute inset-0" @click="open = false"></div>
                            <div class="relative w-full max-w-lg bg-white rounded-2xl border border-slate-200 shadow-xl p-6 max-h-[85vh] overflow-y-auto">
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
                                <ul class="mt-4 space-y-1.5">
                                    @foreach($career->match_reasons ?? [] as $reason)
                                        <li class="text-sm text-slate-600">• {{ $reason }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </template>
                </article>
            @empty
                <div class="md:col-span-2">
                    <x-empty-state title="Aucun métier trouvé" message="Aucun métier ne correspond à cette recherche.">
                        <button type="button" wire:click="resetCareerFilters" class="btn-secondary mt-4">Réinitialiser les filtres</button>
                    </x-empty-state>
                </div>
            @endforelse
        </div>
        <div class="mt-6">{{ $careers->links() }}</div>
    @endif
</div>
