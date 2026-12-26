<div class="page-wrap">
    <x-photo-banner
        image="images/feature-accompagnement.webp"
        alt="Conseillère accompagnant des élèves dans leur orientation"
        eyebrow="Espace conseiller"
        title="Validation des expériences CAP PARCOURS"
        subtitle="Validez ou refusez les expériences des élèves qui vous sont affectés."
    />

    @if (session()->has('success'))
        <div class="flash-success">{{ session('success') }}</div>
    @endif

    @forelse($pending as $exp)
        <div class="card p-6 mb-4">
            <div class="flex justify-between items-start gap-3">
                <div>
                    <h3 class="text-lg font-semibold text-navy">{{ $exp->title }}</h3>
                    <p class="text-sm text-slate-500">Élève : {{ $exp->user->name }}</p>
                    <p class="mt-2 text-slate-600">{{ $exp->description }}</p>
                    <div class="mt-2 flex flex-wrap gap-1">
                        @foreach($exp->skills as $skill)
                            <span class="badge bg-slate-100 text-slate-700">{{ $skill->name }}</span>
                        @endforeach
                    </div>
                </div>
                <span class="badge-warning">En attente</span>
            </div>
            <div class="mt-4">
                <textarea wire:model="comment" placeholder="Commentaire (optionnel)" rows="2" class="w-full mb-3"></textarea>
                <div class="flex gap-3">
                    <button wire:click="validateExperience({{ $exp->id }})" class="btn-success">Valider</button>
                    <button wire:click="rejectExperience({{ $exp->id }})" class="btn-danger">Rejeter</button>
                </div>
            </div>
        </div>
    @empty
        <div class="card p-8 text-center text-slate-500">Aucune expérience en attente de validation.</div>
    @endforelse
</div>
