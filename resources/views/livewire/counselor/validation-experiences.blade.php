<div class="page-wrap space-y-6">
    <x-photo-banner
        image="images/feature-cap-parcours.webp"
        alt="Conseillère examinant les expériences CAP PARCOURS"
        eyebrow="Espace conseiller"
        title="Validation des expériences CAP PARCOURS"
        subtitle="Vérifiez les expériences des élèves qui vous sont affectés."
    />

    @if (session()->has('success'))
        <div class="flash-success">{{ session('success') }}</div>
    @endif
    @if (session()->has('error'))
        <div class="mb-6 p-4 bg-rose-50 text-rose-800 border border-rose-100 rounded-xl">{{ session('error') }}</div>
    @endif

    <div class="flex flex-wrap gap-2">
        @foreach(['pending' => 'En attente', 'validated' => 'Validées', 'all' => 'Toutes'] as $value => $label)
            <button type="button" wire:click="$set('filter', '{{ $value }}')" class="px-3 py-1.5 rounded-lg text-sm border {{ $filter === $value ? 'bg-brand text-white border-brand' : 'bg-white text-navy border-slate-200' }}">{{ $label }}</button>
        @endforeach
    </div>

    <div class="space-y-3">
        @forelse($experiences as $exp)
            <article class="card p-5 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                <div>
                    <h2 class="font-semibold text-navy">{{ $exp->title }}</h2>
                    <p class="text-sm text-slate-500">Élève : {{ $exp->user->name }}</p>
                    <p class="mt-2 text-sm text-slate-600">{{ \Illuminate\Support\Str::limit($exp->description, 160) }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="{{ $exp->statusBadgeClass() }}">{{ $exp->statusLabel() }}</span>
                    <button type="button" wire:click="openReview({{ $exp->id }})" class="btn-secondary text-sm">Examiner</button>
                </div>
            </article>
        @empty
            <div class="card p-8 text-center text-slate-500">Aucune expérience dans ce filtre.</div>
        @endforelse
    </div>

    @if($selected)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/50">
            <div class="card w-full max-w-xl p-6 max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between gap-3 mb-4">
                    <div>
                        <h2 class="text-lg font-semibold text-navy">{{ $selected->title }}</h2>
                        <p class="text-sm text-slate-500">{{ $selected->user->name }}</p>
                    </div>
                    <span class="{{ $selected->statusBadgeClass() }}">{{ $selected->statusLabel() }}</span>
                </div>
                <p class="text-slate-700">{{ $selected->description }}</p>
                <div class="mt-3 flex flex-wrap gap-1">
                    @foreach($selected->skills as $skill)
                        <span class="badge bg-slate-100 text-slate-700">{{ $skill->name }}</span>
                    @endforeach
                </div>
                <div class="mt-4">
                    <label class="block text-sm mb-1 text-navy">Commentaire constructif</label>
                    <textarea wire:model="comment" rows="3" class="w-full" placeholder="Bon projet, bien documenté"></textarea>
                    @error('comment') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div class="mt-5 flex flex-wrap justify-end gap-3">
                    <button type="button" wire:click="closeReview" class="btn-secondary">Fermer</button>
                    @if($selected->status === 'submitted')
                        <button type="button" wire:click="requestClarification" class="btn-danger">Demander une précision</button>
                        <button type="button" wire:click="validateExperience" class="btn-success">Valider l'expérience</button>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
