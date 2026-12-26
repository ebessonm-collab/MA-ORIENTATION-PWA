<div class="page-wrap">
    <x-photo-banner
        image="images/feature-formations.webp"
        alt="Étudiants dans un établissement de formation"
        eyebrow="Formations"
        title="Établissements & Filières en Côte d'Ivoire"
        subtitle="Recherche un établissement, filtre par ville, type ou domaine, puis consulte les filières proposées."
    />

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Nom, sigle, filière ou mot-clé..." class="w-full">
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

    <p class="text-sm text-slate-500 mb-4">{{ $establishments->total() }} établissement{{ $establishments->total() > 1 ? 's' : '' }} trouvé{{ $establishments->total() > 1 ? 's' : '' }}</p>

    <div class="space-y-4">
        @forelse($establishments as $est)
            <div class="card p-5">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-semibold text-navy">{{ $est->name }}</h2>
                        <p class="text-sm text-slate-500">
                            {{ $est->city }}@if($est->region) · {{ $est->region }}@endif — {{ $est->type }}
                        </p>
                    </div>
                    @if($est->acronym)
                        <span class="badge-info">{{ $est->acronym }}</span>
                    @endif
                </div>
                @if($est->description)
                    <p class="text-sm text-slate-600 mt-3">{{ $est->description }}</p>
                @endif
                @if($est->website)
                    <a href="{{ $est->website }}" target="_blank" rel="noopener noreferrer" class="inline-block mt-2 text-sm text-brand font-medium">Site officiel →</a>
                @endif
                <div class="mt-4 space-y-2">
                    @forelse($est->programs as $prog)
                        <div class="border-t border-slate-100 pt-2">
                            <div class="flex flex-col sm:flex-row sm:justify-between gap-1 text-sm">
                                <span class="font-medium text-navy">{{ $prog->name }} ({{ $prog->level }})</span>
                                <span class="text-slate-500">Moy. min. {{ $prog->min_average ?? '—' }} · Séries {{ $prog->series_required ?? '—' }}</span>
                            </div>
                            @if($prog->domain)
                                <p class="text-xs text-accent mt-1">{{ $prog->domain }}</p>
                            @endif
                            @if($prog->description)
                                <p class="text-sm text-slate-600 mt-1">{{ $prog->description }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 border-t border-slate-100 pt-2">Aucune filière ne correspond au filtre actuel.</p>
                    @endforelse
                </div>
            </div>
        @empty
            <div class="card p-8 text-center text-slate-500">Aucun établissement trouvé.</div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $establishments->links() }}
    </div>
</div>
