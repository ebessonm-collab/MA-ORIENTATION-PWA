<div class="page-wrap space-y-6">
    <x-photo-banner
        image="images/feature-formations.webp"
        alt="Étudiants dans une bibliothèque universitaire"
        eyebrow="Administration"
        title="Formations"
        subtitle="Gérez le catalogue des formations post-BAC."
    />

    @if (session()->has('success'))
        <div class="flash-success">{{ session('success') }}</div>
    @endif

    <div class="flex flex-col lg:flex-row gap-3 lg:items-center lg:justify-between">
        <div class="grid sm:grid-cols-3 gap-3 flex-1">
            <input type="search" wire:model.live.debounce.300ms="search" placeholder="Rechercher une formation" class="w-full">
            <select wire:model.live="domain">
                <option value="">Tous les domaines</option>
                @foreach($domains as $item)
                    <option value="{{ $item }}">{{ $item }}</option>
                @endforeach
            </select>
            <select wire:model.live="level">
                <option value="">Tous les niveaux</option>
                @foreach($levels as $item)
                    <option value="{{ $item }}">{{ $item }}</option>
                @endforeach
            </select>
        </div>
        <button type="button" wire:click="create" class="btn-accent">+ Créer une entrée</button>
    </div>

    <div class="card overflow-x-auto">
        <table class="table-clean">
            <thead>
                <tr>
                    <th>Formation</th>
                    <th>Domaine</th>
                    <th>Niveau</th>
                    <th>Établissement</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($trainings as $training)
                    <tr>
                        <td class="font-medium text-navy">{{ $training->name }}</td>
                        <td>{{ $training->domain ?? '—' }}</td>
                        <td>{{ $training->level ?? $training->type ?? '—' }}</td>
                        <td>{{ $training->establishment?->acronym ?? $training->institution ?? '—' }}</td>
                        <td class="whitespace-nowrap">
                            <button type="button" wire:click="edit({{ $training->id }})" class="text-sm text-brand mr-3">Modifier</button>
                            <button type="button" wire:click="delete({{ $training->id }})" wire:confirm="Supprimer cette formation ?" class="text-sm text-rose-600">Supprimer</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-4">{{ $trainings->links() }}</div>
    </div>

    @if($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/50">
            <div class="card w-full max-w-lg p-6 max-h-[90vh] overflow-y-auto">
                <h2 class="text-lg font-semibold text-navy mb-4">{{ $editingId ? 'Modifier la formation' : 'Créer une formation' }}</h2>
                <form wire:submit.prevent="save" class="space-y-3">
                    <input type="text" wire:model="name" placeholder="Nom" class="w-full">
                    @error('name') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
                    <div class="grid sm:grid-cols-2 gap-3">
                        <input type="text" wire:model="type" placeholder="Type (Licence, BTS...)" class="w-full">
                        <input type="text" wire:model="levelName" placeholder="Niveau (Bac+3)" class="w-full">
                    </div>
                    <input type="text" wire:model="domainName" placeholder="Domaine" class="w-full">
                    <input type="text" wire:model="series_required" placeholder="Séries (C,D)" class="w-full">
                    <select wire:model="establishment_id" class="w-full">
                        <option value="">Établissement (optionnel)</option>
                        @foreach($establishments as $establishment)
                            <option value="{{ $establishment->id }}">{{ $establishment->name }}</option>
                        @endforeach
                    </select>
                    <input type="text" wire:model="institution" placeholder="Institution" class="w-full">
                    <textarea wire:model="description" rows="3" placeholder="Description" class="w-full"></textarea>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" wire:click="closeForm" class="btn-secondary">Fermer</button>
                        <button type="submit" class="btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
