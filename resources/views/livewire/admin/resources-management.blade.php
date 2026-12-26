<div class="page-wrap">
    <x-photo-banner
        image="images/feature-formations.webp"
        alt="Ressources de formation pour les élèves"
        eyebrow="Administration"
        title="Gestion des ressources"
        subtitle="Ajoutez ou retirez les ressources visibles par les élèves."
    />

    @if (session()->has('success'))
        <div class="flash-success">{{ session('success') }}</div>
    @endif

    <div class="card p-6 mb-8">
        <h2 class="text-lg font-semibold text-navy mb-4">Ajouter une ressource</h2>
        <form wire:submit.prevent="save" class="space-y-4">
            <input type="text" wire:model="title" placeholder="Titre" class="w-full" required>
            <textarea wire:model="description" placeholder="Description" rows="3" class="w-full"></textarea>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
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
            <button type="submit" class="btn-primary">Ajouter la ressource</button>
        </form>
    </div>

    <div class="space-y-4">
        @foreach($resources as $resource)
            <div class="card p-5 flex justify-between items-start gap-4">
                <div>
                    <h3 class="font-semibold text-navy">{{ $resource->title }}</h3>
                    <p class="text-sm text-slate-500">{{ ucfirst($resource->type) }} — {{ $resource->category }}</p>
                    <p class="text-slate-600 mt-1">{{ $resource->description }}</p>
                    @if($resource->url)
                        <a href="{{ $resource->url }}" target="_blank" class="text-brand text-sm mt-2 inline-block">Voir le lien</a>
                    @endif
                </div>
                <button wire:click="delete({{ $resource->id }})" class="text-rose-500 hover:text-rose-700 text-sm">Supprimer</button>
            </div>
        @endforeach
    </div>
</div>
