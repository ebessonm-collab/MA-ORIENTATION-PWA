<div class="page-wrap space-y-6">
    <x-photo-banner
        image="images/feature-formations.webp"
        alt="Ressources de formation pour les élèves"
        eyebrow="Administration"
        title="Ressources & opportunités"
        subtitle="Ajoutez, filtrez et mettez à jour les ressources visibles par les élèves."
    />

    @if (session()->has('success'))
        <div class="flash-success">{{ session('success') }}</div>
    @endif

    <div class="flex flex-col lg:flex-row gap-3 lg:items-center lg:justify-between">
        <div class="grid sm:grid-cols-3 gap-3 flex-1">
            <input type="search" wire:model.live.debounce.300ms="search" placeholder="Rechercher une ressource" class="w-full">
            <select wire:model.live="typeFilter">
                <option value="">Tous les types</option>
                <option value="document">Document</option>
                <option value="video">Vidéo</option>
                <option value="link">Lien</option>
                <option value="article">Article</option>
            </select>
            <select wire:model.live="categoryFilter">
                <option value="">Toutes les catégories</option>
                <option value="orientation">Orientation</option>
                <option value="metier">Métier</option>
                <option value="formation">Formation</option>
                <option value="competence">Compétence</option>
                <option value="opportunite">Opportunité</option>
                <option value="autre">Autre</option>
            </select>
        </div>
        <button type="button" wire:click="create" class="btn-accent">+ Créer une entrée</button>
    </div>

    <div class="card overflow-x-auto">
        <table class="table-clean">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Type</th>
                    <th>Catégorie</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($resources as $resource)
                    <tr>
                        <td>
                            <p class="font-medium text-navy">{{ $resource->title }}</p>
                            <p class="text-xs text-slate-400">{{ \Illuminate\Support\Str::limit($resource->description, 80) }}</p>
                        </td>
                        <td>{{ $resource->typeLabel() }}</td>
                        <td>{{ $resource->categoryLabel() }}</td>
                        <td><span class="{{ $resource->is_published ? 'badge-success' : 'badge bg-slate-100 text-slate-600' }}">{{ $resource->is_published ? 'Publiée' : 'Brouillon' }}</span></td>
                        <td class="whitespace-nowrap">
                            <button type="button" wire:click="edit({{ $resource->id }})" class="text-sm text-brand mr-3">Modifier</button>
                            <button type="button" wire:click="delete({{ $resource->id }})" wire:confirm="Supprimer cette ressource ?" class="text-sm text-rose-600">Supprimer</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-4">{{ $resources->links() }}</div>
    </div>

    @if($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/50">
            <div class="card w-full max-w-lg p-6">
                <h2 class="text-lg font-semibold text-navy mb-4">{{ $editingId ? 'Modifier la ressource' : 'Créer une ressource' }}</h2>
                <form wire:submit.prevent="save" class="space-y-3">
                    <input type="text" wire:model="title" placeholder="Titre" class="w-full">
                    @error('title') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
                    <textarea wire:model="description" rows="3" placeholder="Description" class="w-full"></textarea>
                    <div class="grid sm:grid-cols-2 gap-3">
                        <select wire:model="type">
                            <option value="document">Document</option>
                            <option value="video">Vidéo</option>
                            <option value="link">Lien</option>
                            <option value="article">Article</option>
                        </select>
                        <select wire:model="category">
                            <option value="orientation">Orientation</option>
                            <option value="metier">Métier</option>
                            <option value="formation">Formation</option>
                            <option value="competence">Compétence</option>
                            <option value="opportunite">Opportunité</option>
                            <option value="autre">Autre</option>
                        </select>
                    </div>
                    <input type="url" wire:model="url" placeholder="Lien (optionnel)" class="w-full">
                    @error('url') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" wire:model="is_published" class="rounded border-slate-300 text-brand">
                        Publiée
                    </label>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" wire:click="closeForm" class="btn-secondary">Fermer</button>
                        <button type="submit" class="btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
