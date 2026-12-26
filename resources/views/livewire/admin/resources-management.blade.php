<div class="max-w-5xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Gestion des ressources</h1>

    @if (session()->has('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow p-6 mb-8">
        <h2 class="text-lg font-semibold mb-4">Ajouter une ressource</h2>
        <form wire:submit.prevent="save" class="space-y-4">
            <input type="text" wire:model="title" placeholder="Titre" class="w-full rounded border-gray-300" required>
            <textarea wire:model="description" placeholder="Description" rows="3" class="w-full rounded border-gray-300"></textarea>
            <div class="grid grid-cols-2 gap-4">
                <select wire:model="type" class="rounded border-gray-300">
                    <option value="document">Document</option>
                    <option value="video">Vidéo</option>
                    <option value="link">Lien</option>
                    <option value="article">Article</option>
                </select>
                <select wire:model="category" class="rounded border-gray-300">
                    <option value="orientation">Orientation</option>
                    <option value="metier">Métier</option>
                    <option value="formation">Formation</option>
                    <option value="competence">Compétence</option>
                    <option value="autre">Autre</option>
                </select>
            </div>
            <input type="url" wire:model="url" placeholder="Lien (optionnel)" class="w-full rounded border-gray-300">
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Ajouter la ressource
            </button>
        </form>
    </div>

    <div class="space-y-4">
        @foreach($resources as $resource)
            <div class="bg-white rounded-xl shadow p-5 flex justify-between items-start">
                <div>
                    <h3 class="font-semibold">{{ $resource->title }}</h3>
                    <p class="text-sm text-gray-500">{{ ucfirst($resource->type) }} — {{ $resource->category }}</p>
                    <p class="text-gray-700 mt-1">{{ $resource->description }}</p>
                    @if($resource->url)
                        <a href="{{ $resource->url }}" target="_blank" class="text-blue-600 text-sm mt-2 inline-block">Voir le lien</a>
                    @endif
                </div>
                <button wire:click="delete({{ $resource->id }})" class="text-red-500 hover:text-red-700 text-sm">Supprimer</button>
            </div>
        @endforeach
    </div>
</div>
