<div class="page-wrap max-w-4xl">
    <x-photo-banner
        image="images/role-parent-eleve.webp"
        alt="Parent suivant les alertes du parcours de son enfant"
        eyebrow="Espace parent"
        title="Alertes & notifications"
        subtitle="Notes, validations CAP PARCOURS, bulletins et séances d'orientation."
    />

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
        <div class="flex flex-wrap gap-2">
            @foreach([
                'all' => 'Toutes',
                'unread' => 'Non lues',
                'experience' => 'CAP PARCOURS',
                'session' => 'Séances',
                'counselor_note' => 'Conseils',
                'info' => 'Autres',
            ] as $value => $label)
                <button type="button" wire:click="$set('filter', '{{ $value }}')" class="px-3 py-1.5 rounded-lg text-sm border {{ $filter === $value ? 'bg-brand text-white border-brand' : 'bg-white text-navy border-slate-200' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>
        @if($unreadCount > 0)
            <button type="button" wire:click="markAllAsRead" class="text-sm text-brand">Tout marquer comme lu</button>
        @endif
    </div>

    @forelse($notifications as $notif)
        <div class="card p-4 mb-3 {{ $notif->read_at ? 'opacity-70' : 'border-l-4 border-accent' }}">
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
