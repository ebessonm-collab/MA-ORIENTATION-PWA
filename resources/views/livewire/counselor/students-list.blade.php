<div class="page-wrap space-y-6">
    <x-photo-banner
        image="images/feature-accompagnement.webp"
        alt="Conseiller suivant les dossiers de ses élèves"
        eyebrow="Espace conseiller"
        title="Mes élèves"
        subtitle="Consultez les dossiers des élèves qui vous sont affectés."
    />

    <div class="card p-4">
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Rechercher par nom, matricule ou établissement" class="w-full">
    </div>

    <div class="grid md:grid-cols-2 gap-4">
        @forelse($students as $row)
            <article class="card p-5">
                <div class="flex justify-between gap-3">
                    <div>
                        <h2 class="font-semibold text-navy">{{ $row['student']->name }}</h2>
                        <p class="text-sm text-slate-500">{{ $row['student']->school_name ?? 'Établissement à renseigner' }}</p>
                        <p class="text-xs text-slate-400 mt-1">{{ $row['latest']?->level ?? '—' }} · Série {{ $row['latest']?->series_code ?? '—' }}</p>
                    </div>
                    <span class="badge-info">{{ $row['latest']?->average !== null ? $row['latest']->average.'/20' : '—' }}</span>
                </div>
                <p class="text-sm text-slate-600 mt-3">{{ $row['pending'] }} expérience(s) en attente · {{ $row['validated'] }} validée(s)</p>
                <div class="mt-4 flex gap-3">
                    <a href="{{ route('counselor.student', $row['student']) }}" class="btn-primary text-sm">Voir dossier</a>
                    <a href="{{ route('counselor.sessions', ['eleve' => $row['student']->id]) }}" class="btn-secondary text-sm">Planifier séance</a>
                </div>
            </article>
        @empty
            <div class="card p-8 text-slate-500 md:col-span-2">Aucun élève ne correspond à votre recherche.</div>
        @endforelse
    </div>
</div>
