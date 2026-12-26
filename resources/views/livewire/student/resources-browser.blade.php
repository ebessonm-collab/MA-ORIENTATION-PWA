<div class="max-w-5xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Ressources utiles</h1>

    <div class="flex flex-col md:flex-row gap-4 mb-6">
        <input type="text" wire:model.live="search" placeholder="Rechercher une ressource..."
               class="flex-1 rounded-lg border-gray-300">
        <select wire:model.live="category" class="rounded-lg border-gray-300">
            <option value="">Toutes les catégories</option>
            <option value="orientation">Orientation</option>
            <option value="metier">Métier</option>
            <option value="formation">Formation</option>
            <option value="competence">Compétence</option>
            <option value="autre">Autre</option>
        </select>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse($resources as $resource)
            <div class="bg-white rounded-xl shadow p-5 hover:shadow-md transition">
                <div class="flex items-start justify-between">
                    <div>
                        <span class="text-xs font-medium px-2 py-1 rounded-full
                            @if($resource->type === 'video') bg-red-100 text-red-700
                            @elseif($resource->type === 'link') bg-blue-100 text-blue-700
                            @else bg-gray-100 text-gray-700 @endif">
                            {{ ucfirst($resource->type) }}
                        </span>
                        <h3 class="font-semibold text-lg mt-2">{{ $resource->title }}</h3>
                        <p class="text-gray-600 text-sm mt-1 line-clamp-3">{{ $resource->description }}</p>
                    </div>
                </div>
                @if($resource->url)
                    <a href="{{ $resource->url }}" target="_blank"
                       class="inline-block mt-4 text-blue-600 hover:text-blue-800 font-medium text-sm">
                        Consulter →
                    </a>
                @endif
            </div>
        @empty
            <div class="col-span-full text-center py-12 text-gray-500">
                Aucune ressource disponible pour le moment.
            </div>
        @endforelse
    </div>
</div>
