<div class="page-wrap space-y-6">
    <x-photo-banner
        image="images/feature-formations.webp"
        alt="Campus universitaire en Côte d'Ivoire"
        eyebrow="Administration"
        title="Établissements"
        subtitle="Gérez les universités, grandes écoles et établissements du catalogue."
    />

    @if (session()->has('success'))
        <div class="flash-success">{{ session('success') }}</div>
    @endif

    <div class="flex flex-col lg:flex-row gap-3 lg:items-center lg:justify-between">
        <div class="grid sm:grid-cols-3 gap-3 flex-1">
            <input type="search" wire:model.live.debounce.300ms="search" placeholder="Rechercher un établissement" class="w-full">
            <select wire:model.live="city">
                <option value="">Toutes les villes</option>
                @foreach($cities as $item)
                    <option value="{{ $item }}">{{ $item }}</option>
                @endforeach
            </select>
            <select wire:model.live="type">
                <option value="">Tous les types</option>
                @foreach($types as $item)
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
                    <th>Établissement</th>
                    <th>Ville</th>
                    <th>Type</th>
                    <th>Filières</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($establishments as $establishment)
                    <tr>
                        <td>
                            <p class="font-medium text-navy">{{ $establishment->name }}</p>
                            <p class="text-xs text-slate-400">{{ $establishment->acronym }}</p>
                        </td>
                        <td>{{ $establishment->city }}</td>
                        <td>{{ $establishment->type }}</td>
                        <td>{{ $establishment->programs_count }}</td>
                        <td class="whitespace-nowrap">
                            <button type="button" wire:click="edit({{ $establishment->id }})" class="text-sm text-brand mr-3">Modifier</button>
                            <button type="button" wire:click="delete({{ $establishment->id }})" wire:confirm="Supprimer cet établissement ?" class="text-sm text-rose-600">Supprimer</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-4">{{ $establishments->links() }}</div>
    </div>

    @if($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/50">
            <div class="card w-full max-w-lg p-6 max-h-[90vh] overflow-y-auto">
                <h2 class="text-lg font-semibold text-navy mb-4">{{ $editingId ? 'Modifier l\'établissement' : 'Créer un établissement' }}</h2>
                <form wire:submit.prevent="save" class="space-y-3">
                    <input type="text" wire:model="name" placeholder="Nom" class="w-full">
                    @error('name') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
                    <input type="text" wire:model="acronym" placeholder="Sigle" class="w-full">
                    <div class="grid sm:grid-cols-2 gap-3">
                        <input type="text" wire:model="cityName" placeholder="Ville" class="w-full">
                        <input type="text" wire:model="typeName" placeholder="Type" class="w-full">
                    </div>
                    <input type="text" wire:model="region" placeholder="Région" class="w-full">
                    <input type="url" wire:model="website" placeholder="Site web" class="w-full">
                    @error('website') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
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
