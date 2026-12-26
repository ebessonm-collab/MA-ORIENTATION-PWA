<div class="page-wrap space-y-6">
    <x-photo-banner
        image="images/feature-accompagnement.webp"
        alt="Conseillère accompagnant des élèves dans leur orientation"
        eyebrow="Espace conseiller"
        title="Tableau de bord Conseiller"
        subtitle="Suivez vos élèves, les validations CAP PARCOURS et les séances d'orientation."
    />

    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <article class="card p-5">
            <p class="text-sm text-slate-500">Élèves suivis</p>
            <p class="mt-1 text-2xl font-bold text-navy">{{ $studentsCount }}</p>
        </article>
        <article class="card p-5">
            <p class="text-sm text-slate-500">Expériences en attente</p>
            <p class="mt-1 text-2xl font-bold text-navy">{{ $pendingExperiences }}</p>
        </article>
        <article class="card p-5">
            <p class="text-sm text-slate-500">Séances à venir</p>
            <p class="mt-1 text-2xl font-bold text-navy">{{ $upcomingSessions }}</p>
        </article>
        <article class="card p-5">
            <p class="text-sm text-slate-500">Conseils partagés</p>
            <p class="mt-1 text-2xl font-bold text-navy">{{ $notesCount }}</p>
        </article>
    </section>

    <section class="card overflow-hidden">
        <div class="p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-100">
            <h2 class="text-lg font-semibold text-navy">Mes élèves</h2>
            <input type="search" wire:model.live.debounce.300ms="search" placeholder="Rechercher un élève" class="w-full sm:w-72">
        </div>
        <div class="overflow-x-auto">
            <table class="table-clean">
                <thead>
                    <tr>
                        <th>Élève</th>
                        <th>Classe / série</th>
                        <th>Moyenne</th>
                        <th>CAP en attente</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($students as $row)
                        <tr>
                            <td>
                                <p class="font-medium text-navy">{{ $row['student']->name }}</p>
                                <p class="text-xs text-slate-400">{{ $row['student']->matricule ?? '—' }}</p>
                            </td>
                            <td>{{ $row['latest']?->level ?? '—' }} {{ $row['latest']?->series_code }}</td>
                            <td>{{ $row['latest']?->average !== null ? $row['latest']->average.'/20' : '—' }}</td>
                            <td>{{ $row['pending'] }}</td>
                            <td class="space-x-2 whitespace-nowrap">
                                <a href="{{ route('counselor.student', $row['student']) }}" class="text-sm text-brand">Voir dossier</a>
                                <a href="{{ route('counselor.sessions', ['eleve' => $row['student']->id]) }}" class="text-sm text-accent">Planifier séance</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">Aucun élève affecté pour le moment.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
