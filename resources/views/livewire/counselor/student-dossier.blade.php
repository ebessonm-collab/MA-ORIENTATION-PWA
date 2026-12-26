<div class="page-wrap space-y-6">
    <x-photo-banner
        image="images/feature-suivi-scolaire.webp"
        alt="Suivi scolaire d'un élève accompagné par son conseiller"
        eyebrow="Dossier élève"
        title="{{ $student->name }}"
        subtitle="Identité, résultats, CAP PARCOURS, séances et conseils d'orientation."
    />

    @if (session()->has('success'))
        <div class="flash-success">{{ session('success') }}</div>
    @endif

    <section class="card p-6">
        <div class="flex flex-wrap gap-2 mb-3">
            <span class="badge bg-accent text-white">{{ $latestResult->level ?? 'Classe à renseigner' }}</span>
            <span class="badge-info">Série {{ $latestResult->series_code ?? '—' }}</span>
            <span class="badge bg-slate-100 text-slate-700">{{ $student->school_name ?? 'Établissement à renseigner' }}</span>
        </div>
        <p class="text-sm text-slate-500">Matricule : {{ $student->matricule ?? '—' }} · Moyenne : {{ $latestResult?->average !== null ? $latestResult->average.'/20' : '—' }}</p>
    </section>

    <section class="card overflow-hidden">
        <div class="p-5 border-b border-slate-100">
            <h2 class="text-lg font-semibold text-navy">Notes par matière</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="table-clean">
                <thead>
                    <tr>
                        <th>Matière</th>
                        <th>Coefficient</th>
                        <th>Note</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse(($latestResult?->items ?? collect()) as $item)
                        <tr>
                            <td>{{ $item->subject?->name ?? 'Matière' }}</td>
                            <td>{{ $item->coefficient }}</td>
                            <td class="font-semibold text-navy">{{ $item->grade }}/20</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-4 py-6 text-center text-slate-500">Aucune note détaillée pour le dernier bulletin.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="grid lg:grid-cols-2 gap-6">
        <div class="card p-6">
            <h2 class="text-lg font-semibold text-navy mb-4">CAP PARCOURS</h2>
            @forelse($experiences as $experience)
                <article class="py-3 border-b border-slate-100 last:border-0">
                    <div class="flex justify-between gap-3">
                        <p class="font-medium text-navy">{{ $experience->title }}</p>
                        <span class="{{ $experience->statusBadgeClass() }}">{{ $experience->statusLabel() }}</span>
                    </div>
                    <p class="text-sm text-slate-600 mt-1">{{ $experience->description }}</p>
                    <div class="mt-2 flex flex-wrap gap-1">
                        @foreach($experience->skills as $skill)
                            <span class="badge bg-slate-100 text-slate-700">{{ $skill->name }}</span>
                        @endforeach
                    </div>
                </article>
            @empty
                <p class="text-sm text-slate-500">Aucune expérience documentée.</p>
            @endforelse
        </div>

        <div class="card p-6">
            <h2 class="text-lg font-semibold text-navy mb-4">Séances d'orientation</h2>
            @forelse($sessions as $session)
                <div class="flex justify-between gap-3 py-3 border-b border-slate-100 last:border-0">
                    <div>
                        <p class="font-medium text-navy">{{ $session->subject }}</p>
                        <p class="text-xs text-slate-500">{{ $session->scheduled_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <span class="{{ $session->statusBadgeClass() }}">{{ $session->statusLabel() }}</span>
                </div>
            @empty
                <p class="text-sm text-slate-500">Aucune séance pour cet élève.</p>
            @endforelse
            <a href="{{ route('counselor.sessions', ['eleve' => $student->id]) }}" class="inline-block mt-4 text-sm text-brand">Planifier une séance →</a>
        </div>
    </section>

    <section class="card p-6">
        <h2 class="text-lg font-semibold text-navy mb-4">Conseil / Recommandation du conseiller</h2>
        <form wire:submit.prevent="saveNote" class="space-y-4">
            <textarea wire:model="noteBody" rows="4" class="w-full" placeholder="Rédigez un conseil constructif pour l'élève et, si besoin, pour sa famille."></textarea>
            @error('noteBody') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" wire:model="visibleToParent" class="rounded border-slate-300 text-brand">
                Visible par le parent
            </label>
            <button type="submit" class="btn-primary">Enregistrer le conseil</button>
        </form>

        <div class="mt-6 space-y-3">
            @forelse($notes as $note)
                <article class="p-4 rounded-xl bg-slate-50">
                    <p class="text-sm text-slate-700">{{ $note->body }}</p>
                    <p class="text-xs text-slate-400 mt-2">
                        {{ $note->created_at->format('d/m/Y H:i') }}
                        · {{ $note->visible_to_parent ? 'Visible par le parent' : 'Interne conseiller' }}
                    </p>
                </article>
            @empty
                <p class="text-sm text-slate-500">Aucun conseil enregistré pour le moment.</p>
            @endforelse
        </div>
    </section>
</div>
