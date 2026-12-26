<div class="page-wrap max-w-3xl">
    <x-photo-banner
        image="images/role-parent-eleve.webp"
        alt="Parent suivant les alertes du parcours de son enfant"
        eyebrow="Espace parent"
        title="Alertes"
        subtitle="Les notifications liées au parcours de votre enfant."
    />

    @forelse($notifications as $notif)
        <div class="card p-4 mb-3 {{ $notif->read_at ? 'opacity-70' : 'border-l-4 border-blue-500' }}">
            <div class="flex justify-between gap-3">
                <h3 class="font-semibold text-navy">{{ $notif->data['title'] ?? 'Alerte' }}</h3>
                <span class="text-xs text-slate-400">{{ $notif->created_at->diffForHumans() }}</span>
            </div>
            <p class="text-slate-600 mt-1">{{ $notif->data['message'] ?? '' }}</p>
            @if(!$notif->read_at)
                <button wire:click="markAsRead('{{ $notif->id }}')" class="text-sm text-brand mt-2">Marquer comme lu</button>
            @endif
        </div>
    @empty
        <div class="card p-8 text-center text-slate-500">Aucune alerte pour le moment.</div>
    @endforelse
</div>
