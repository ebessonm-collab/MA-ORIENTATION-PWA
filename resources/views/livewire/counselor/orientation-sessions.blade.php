<div class="page-wrap space-y-6">
    <x-photo-banner
        image="images/feature-accompagnement.webp"
        alt="Séance d'orientation entre un conseiller et un élève"
        eyebrow="Espace conseiller"
        title="Séances d'orientation"
        subtitle="Planifiez, suivez et clôturez les entretiens avec vos élèves."
    />

    @if (session()->has('success'))
        <div class="flash-success">{{ session('success') }}</div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex flex-wrap gap-2">
            @foreach(['upcoming' => 'À venir', 'completed' => 'Terminées', 'cancelled' => 'Annulées', 'all' => 'Toutes'] as $value => $label)
                <button type="button" wire:click="$set('filter', '{{ $value }}')" class="px-3 py-1.5 rounded-lg text-sm border {{ $filter === $value ? 'bg-brand text-white border-brand' : 'bg-white text-navy border-slate-200' }}">{{ $label }}</button>
            @endforeach
        </div>
        <button type="button" wire:click="openForm" class="btn-accent">+ Planifier une séance</button>
    </div>

    <div class="space-y-3">
        @forelse($sessions as $session)
            <article class="card p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="font-semibold text-navy">{{ $session->subject }}</h2>
                    <p class="text-sm text-slate-500">{{ $session->student?->name }} · {{ $session->scheduled_at->format('d/m/Y H:i') }}</p>
                    @if($session->notes)
                        <p class="text-sm text-slate-600 mt-2">{{ $session->notes }}</p>
                    @endif
                </div>
                <div class="flex items-center gap-3">
                    <span class="{{ $session->statusBadgeClass() }}">{{ $session->statusLabel() }}</span>
                    @if($session->status === 'planned')
                        <button type="button" wire:click="markCompleted({{ $session->id }})" class="text-sm text-emerald-700">Marquer terminée</button>
                        <button type="button" wire:click="cancel({{ $session->id }})" class="text-sm text-rose-600">Annuler</button>
                    @endif
                </div>
            </article>
        @empty
            <div class="card p-8 text-center text-slate-500">Aucune séance dans ce filtre.</div>
        @endforelse
    </div>

    @if($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/50">
            <div class="card w-full max-w-lg p-6">
                <h2 class="text-lg font-semibold text-navy mb-4">Planifier une séance</h2>
                <form wire:submit.prevent="save" class="space-y-4">
                    <div>
                        <label class="block text-sm mb-1 text-navy">Élève</label>
                        <select wire:model="studentId" class="w-full" required>
                            <option value="">Choisir un élève affecté</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}">{{ $student->name }}</option>
                            @endforeach
                        </select>
                        @error('studentId') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm mb-1 text-navy">Date et heure</label>
                        <input type="datetime-local" wire:model="scheduledAt" class="w-full" required>
                        @error('scheduledAt') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm mb-1 text-navy">Motif</label>
                        <select wire:model="subject" class="w-full">
                            @foreach($subjects as $item)
                                <option value="{{ $item }}">{{ $item }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm mb-1 text-navy">Notes</label>
                        <textarea wire:model="notes" rows="3" class="w-full"></textarea>
                    </div>
                    <div class="flex justify-end gap-3">
                        <button type="button" wire:click="closeForm" class="btn-secondary">Fermer</button>
                        <button type="submit" class="btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
