<div class="page-wrap">
    <x-photo-banner
        image="images/feature-cap-parcours.webp"
        alt="Jeune diplômée présentant les preuves de son parcours"
        eyebrow="Passeport de compétences"
        title="Mon CAP PARCOURS"
        subtitle="Ajoute tes expériences et fais-les valider par ton conseiller."
    />

    @if (session()->has('success'))
        <div class="flash-success">{{ session('success') }}</div>
    @endif

    <div class="card p-6 mb-8">
        <h2 class="text-lg font-semibold text-navy mb-4">Ajouter une expérience</h2>
        <form wire:submit.prevent="save" class="space-y-4">
            <input type="text" wire:model="title" placeholder="Titre de l'expérience" class="w-full">
            <textarea wire:model="description" placeholder="Description" rows="3" class="w-full"></textarea>
            <select wire:model="type" class="w-full">
                <option value="scolaire">Scolaire</option>
                <option value="extra">Extra-scolaire</option>
                <option value="stage">Stage</option>
                <option value="projet">Projet</option>
            </select>
            <div>
                <label class="block text-sm font-medium text-navy mb-2">Compétences mobilisées</label>
                <div class="grid grid-cols-2 gap-2">
                    @foreach($skills as $skill)
                        <label class="flex items-center gap-2 text-sm text-slate-600">
                            <input type="checkbox" wire:model="selectedSkills" value="{{ $skill->id }}" class="rounded border-slate-300 text-brand">
                            {{ $skill->name }}
                        </label>
                    @endforeach
                </div>
            </div>
            <button type="submit" class="btn-success">Ajouter</button>
        </form>
    </div>

    <div class="space-y-4">
        @forelse($experiences as $exp)
            <div class="card p-5">
                <div class="flex justify-between gap-3">
                    <h3 class="font-semibold text-lg text-navy">{{ $exp->title }}</h3>
                    <span class="{{ $exp->status === 'validated' ? 'badge-success' : ($exp->status === 'rejected' ? 'badge-danger' : 'badge-warning') }}">
                        {{ $exp->status === 'validated' ? 'Validée' : ($exp->status === 'rejected' ? 'Rejetée' : 'En attente') }}
                    </span>
                </div>
                <p class="text-slate-600 mt-2">{{ $exp->description }}</p>
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach($exp->skills as $skill)
                        <span class="badge bg-slate-100 text-slate-700">{{ $skill->name }}</span>
                    @endforeach
                </div>
                @if($exp->counselor_comment)
                    <p class="mt-3 text-sm text-blue-700"><strong>Commentaire conseiller :</strong> {{ $exp->counselor_comment }}</p>
                @endif
            </div>
        @empty
            <div class="card p-8 text-center text-slate-500">Aucune expérience pour le moment.</div>
        @endforelse
    </div>
</div>
