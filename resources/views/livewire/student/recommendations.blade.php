<div class="page-wrap">
    <x-photo-banner
        image="images/feature-metiers.webp"
        alt="Professionnel explorant des pistes de métiers et de formations"
        eyebrow="Métiers et formations"
        title="Recommandations indicatives"
        subtitle="Ces suggestions sont basées sur ton profil actuel. Elles ne constituent pas une décision d’admission ni une garantie. Vérifie toujours les conditions officielles auprès des établissements."
    />

    @if($lastResult)
        <div class="rounded-xl border border-blue-200 bg-blue-50 p-4 mb-6">
            <p class="font-medium text-navy">Base de la suggestion :</p>
            <ul class="list-disc ml-5 text-sm mt-1 text-slate-600">
                <li>Moyenne récente : {{ $average }}/20</li>
                <li>Série : {{ $series ?? 'Non renseignée' }}</li>
                <li>Année : {{ $lastResult->academic_year }}</li>
            </ul>
        </div>
    @else
        <p class="text-slate-500 mb-6">Saisis d'abord tes résultats pour obtenir des recommandations plus précises. En attendant, tu peux explorer le catalogue des formations et des métiers.</p>
    @endif

    <div class="flex items-end justify-between gap-3 mb-3">
        <h2 class="text-xl font-semibold text-navy">Formations potentiellement compatibles</h2>
        <p class="text-sm text-slate-500">{{ $formations->total() }} formation{{ $formations->total() > 1 ? 's' : '' }} · {{ $trainingCount }} parcours référencés</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-3 mb-4">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Rechercher une formation..." class="w-full">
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

    <div class="grid md:grid-cols-2 gap-4 mb-4">
        @forelse($formations as $prog)
            <div class="card p-5">
                <div class="flex items-start justify-between gap-3">
                    <h3 class="font-semibold text-navy">{{ $prog->name }}</h3>
                    @if($prog->domain)
                        <span class="badge-info">{{ $prog->domain }}</span>
                    @endif
                </div>
                <p class="text-sm text-slate-500">{{ $prog->establishment->name }} — {{ $prog->establishment->city }}</p>
                <p class="text-sm mt-1">Niveau : {{ $prog->level }} · Séries : {{ $prog->series_required ?? '—' }}</p>
                @if($prog->description)
                    <p class="text-sm text-slate-600 mt-2">{{ $prog->description }}</p>
                @endif
                <p class="text-sm text-brand mt-2">
                    Correspondance indicative : moyenne ≥ {{ $prog->min_average ?? '—' }}
                    @if($series) et série {{ $series }} @endif
                </p>
                <p class="text-xs text-slate-400 mt-2">À vérifier auprès de l’établissement (conditions officielles de l’année en cours).</p>
            </div>
        @empty
            <p class="text-slate-500">Aucune formation ne correspond encore aux critères indicatifs. Continue à enrichir ton profil ou élargis les filtres.</p>
        @endforelse
    </div>
    <div class="mb-8">{{ $formations->links() }}</div>

    <h2 class="text-xl font-semibold text-navy mb-3">Métiers à explorer</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-4">
        <input type="text" wire:model.live.debounce.300ms="careerSearch" placeholder="Rechercher un métier..." class="w-full">
        <select wire:model.live="careerDomain" class="w-full">
            <option value="">Tous les domaines</option>
            @foreach($careerDomains as $d)
                <option value="{{ $d }}">{{ $d }}</option>
            @endforeach
        </select>
    </div>
    <p class="text-sm text-slate-500 mb-4">{{ $careers->total() }} métier{{ $careers->total() > 1 ? 's' : '' }}</p>
    <div class="space-y-3">
        @forelse($careers as $career)
            <div class="card p-5">
                <div class="flex items-start justify-between gap-3">
                    <h3 class="font-semibold text-navy">{{ $career->name }}</h3>
                    @if($career->domain)
                        <span class="badge-info">{{ $career->domain }}</span>
                    @endif
                </div>
                <p class="text-sm text-slate-600 mt-1">{{ $career->description }}</p>
                <p class="text-xs text-slate-500 mt-2">Niveau : {{ $career->level_required ?? '—' }} · Séries conseillées : {{ $career->series_recommended ?? '—' }}</p>
                @if($career->skills)
                    <p class="text-sm text-slate-600 mt-2"><span class="font-medium text-navy">Compétences clés :</span> {{ $career->skills }}</p>
                @endif
                @if($career->outlook)
                    <p class="text-sm text-slate-600 mt-1"><span class="font-medium text-navy">Perspectives :</span> {{ $career->outlook }}</p>
                @endif
                <p class="text-xs text-slate-400 mt-2">Suggestion indicative basée sur les métiers fréquents en Côte d’Ivoire.</p>
            </div>
        @empty
            <p class="text-slate-500">Aucun métier ne correspond à cette recherche.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $careers->links() }}</div>
</div>
