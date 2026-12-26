<div class="page-wrap">
    <x-photo-banner
        image="images/feature-formations.webp"
        alt="Espace de formation et de ressources documentaires"
        eyebrow="Ressources"
        title="Ressources utiles"
        subtitle="Documents, vidéos et liens pour avancer dans ton orientation."
    />

    <div class="flex flex-col md:flex-row gap-4 mb-6">
        <input type="text" wire:model.live="search" placeholder="Rechercher une ressource..." class="flex-1">
        <select wire:model.live="category" class="md:w-56">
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
            <div class="card p-5 hover:shadow-md transition">
                <span class="badge {{ $resource->type === 'video' ? 'bg-rose-100 text-rose-700' : ($resource->type === 'link' ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-700') }}">
                    {{ ucfirst($resource->type) }}
                </span>
                <h3 class="font-semibold text-lg text-navy mt-2">{{ $resource->title }}</h3>
                <p class="text-slate-500 text-sm mt-1 line-clamp-3">{{ $resource->description }}</p>
                @if($resource->url)
                    <a href="{{ $resource->url }}" target="_blank" class="inline-block mt-4 text-brand font-medium text-sm">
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
</div>
