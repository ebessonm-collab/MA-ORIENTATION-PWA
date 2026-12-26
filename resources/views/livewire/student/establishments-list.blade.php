<div class="page-wrap">
    <x-photo-banner
        image="images/feature-formations.webp"
        alt="Étudiants dans un établissement de formation"
        eyebrow="Formations"
        title="Établissements & Filières en Côte d'Ivoire"
        subtitle="Recherche un établissement et consulte les filières proposées."
    />

    <div class="flex flex-col sm:flex-row gap-4 mb-6">
        <input type="text" wire:model.live="search" placeholder="Rechercher un établissement..." class="flex-1">
        <select wire:model.live="city" class="sm:w-56">
            <option value="">Toutes les villes</option>
            @foreach($cities as $c)
                <option value="{{ $c }}">{{ $c }}</option>
            @endforeach
        </select>
    </div>

    <div class="space-y-4">
        @forelse($establishments as $est)
            <div class="card p-5">
                <h2 class="text-xl font-semibold text-navy">{{ $est->name }}</h2>
                <p class="text-sm text-slate-500">{{ $est->city }} — {{ $est->type }}</p>
                <div class="mt-3 space-y-2">
                    @foreach($est->programs as $prog)
                        <div class="flex justify-between text-sm border-t border-slate-100 pt-2">
                            <span>{{ $prog->name }} ({{ $prog->level }})</span>
                            <span class="text-slate-500">Moy. min. {{ $prog->min_average ?? '—' }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="card p-8 text-center text-slate-500">Aucun établissement trouvé.</div>
        @endforelse
    </div>
</div>
