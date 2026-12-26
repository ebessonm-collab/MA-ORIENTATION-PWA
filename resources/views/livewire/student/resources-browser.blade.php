<div class="page-wrap">
    <x-photo-banner
        image="images/feature-formations.webp"
        alt="Espace de formation et de ressources documentaires"
        eyebrow="Ressources"
        title="Ressources et opportunités"
        subtitle="Concours, bourses, salons, plateformes officielles et documents pour avancer dans ton orientation."
    />

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Rechercher une opportunité..." class="w-full md:col-span-1">
        <select wire:model.live="category" class="w-full">
            <option value="">Toutes les catégories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}">{{ (new \App\Models\Resource(['category' => $cat]))->categoryLabel() }}</option>
            @endforeach
        </select>
        <select wire:model.live="type" class="w-full">
            <option value="">Tous les types</option>
            <option value="link">Lien</option>
            <option value="article">Article</option>
            <option value="document">Document</option>
            <option value="video">Vidéo</option>
        </select>
    </div>

    <p class="text-sm text-slate-500 mb-4">{{ $resources->total() }} ressource{{ $resources->total() > 1 ? 's' : '' }}</p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse($resources as $resource)
            <div class="card p-5 hover:shadow-md transition">
                <div class="flex flex-wrap gap-2">
                    <span class="badge {{ $resource->type === 'video' ? 'bg-rose-100 text-rose-700' : ($resource->type === 'link' ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-700') }}">
                        {{ $resource->typeLabel() }}
                    </span>
                    @if($resource->category)
                        <span class="badge-info">{{ $resource->categoryLabel() }}</span>
                    @endif
                </div>
                <h3 class="font-semibold text-lg text-navy mt-2">{{ $resource->title }}</h3>
                <p class="text-slate-500 text-sm mt-1">{{ $resource->description }}</p>
                @if($resource->url)
                    <a href="{{ $resource->url }}" target="_blank" rel="noopener noreferrer" class="inline-block mt-4 text-brand font-medium text-sm">
                        Consulter →
                    </a>
                @endif
            </div>
        @empty
            <div class="col-span-full card p-12 text-center text-slate-500">
                Aucune ressource disponible pour le moment.
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $resources->links() }}
    </div>
</div>
