<div class="page-wrap space-y-6">
    <x-photo-banner
        image="images/feature-metiers.webp"
        alt="Professionnel au travail illustrant le catalogue des métiers"
        eyebrow="Administration"
        title="Métiers"
        subtitle="Gérez les fiches métiers proposées aux élèves."
    />

    @if (session()->has('success'))
        <div class="flash-success">{{ session('success') }}</div>
    @endif

    <div class="flex flex-col lg:flex-row gap-3 lg:items-center lg:justify-between">
        <div class="grid sm:grid-cols-3 gap-3 flex-1">
            <input type="search" wire:model.live.debounce.300ms="search" placeholder="Rechercher un métier" class="w-full">
            <select wire:model.live="domain">
                <option value="">Tous les domaines</option>
                @foreach($domains as $item)
                    <option value="{{ $item }}">{{ $item }}</option>
                @endforeach
            </select>
            <select wire:model.live="series">
                <option value="">Toutes les séries</option>
                @foreach(['A1', 'A2', 'C', 'D'] as $item)
                    <option value="{{ $item }}">Série {{ $item }}</option>
                @endforeach
            </select>
        </div>
        <button type="button" wire:click="create" class="btn-accent">+ Créer une entrée</button>
    </div>

    <div class="card overflow-x-auto">
        <table class="table-clean">
            <thead>
                <tr>
                    <th>Métier</th>
                    <th>Domaine</th>
                    <th>Niveau</th>
                    <th>Séries</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($careers as $career)
                    <tr>
                        <td class="font-medium text-navy">{{ $career->name }}</td>
                        <td>{{ $career->domain ?? '—' }}</td>
                        <td>{{ $career->level_required ?? '—' }}</td>
                        <td>{{ $career->series_recommended ?? '—' }}</td>
                        <td class="whitespace-nowrap">
                            <button type="button" wire:click="edit({{ $career->id }})" class="text-sm text-brand mr-3">Modifier</button>
                            <button type="button" wire:click="delete({{ $career->id }})" wire:confirm="Supprimer ce métier ?" class="text-sm text-rose-600">Supprimer</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-4">{{ $careers->links() }}</div>
    </div>

    @if($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/50">
            <div class="card w-full max-w-lg p-6 max-h-[90vh] overflow-y-auto">
                <h2 class="text-lg font-semibold text-navy mb-4">{{ $editingId ? 'Modifier le métier' : 'Créer un métier' }}</h2>
                <form wire:submit.prevent="save" class="space-y-3">
                    <input type="text" wire:model="name" placeholder="Nom" class="w-full">
                    @error('name') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
                    <div class="grid sm:grid-cols-2 gap-3">
                        <input type="text" wire:model="domainName" placeholder="Domaine" class="w-full">
                        <input type="text" wire:model="level_required" placeholder="Niveau requis" class="w-full">
                    </div>
                    <input type="text" wire:model="series_recommended" placeholder="Séries conseillées" class="w-full">
                    <textarea wire:model="description" rows="3" placeholder="Description" class="w-full"></textarea>
                    <textarea wire:model="skills" rows="2" placeholder="Compétences clés" class="w-full"></textarea>
                    <textarea wire:model="outlook" rows="2" placeholder="Perspectives" class="w-full"></textarea>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" wire:click="closeForm" class="btn-secondary">Fermer</button>
                        <button type="submit" class="btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
