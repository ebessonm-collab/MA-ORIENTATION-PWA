<div class="max-w-3xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Alertes</h1>

    @forelse($notifications as $notif)
        <div class="bg-white rounded-xl shadow p-4 mb-3 {{ $notif->read_at ? 'opacity-70' : 'border-l-4 border-blue-500' }}">
            <div class="flex justify-between">
                <h3 class="font-semibold">{{ $notif->data['title'] ?? 'Alerte' }}</h3>
                <span class="text-xs text-gray-500">{{ $notif->created_at->diffForHumans() }}</span>
            </div>
            <p class="text-gray-700 mt-1">{{ $notif->data['message'] ?? '' }}</p>
            @if(!$notif->read_at)
                <button wire:click="markAsRead('{{ $notif->id }}')" class="text-sm text-blue-600 mt-2">Marquer comme lu</button>
            @endif
        </div>
    @empty
        <p class="text-gray-500">Aucune alerte pour le moment.</p>
    @endforelse
</div>
