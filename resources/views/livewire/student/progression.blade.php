<div class="max-w-4xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-2">Ma progression</h1>
    <p class="text-3xl font-bold text-blue-600 mb-6">{{ $totalPoints }} points</p>

    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
        @foreach($badges as $badge)
            <div class="p-4 rounded-xl border {{ in_array($badge->id, $earned) ? 'bg-yellow-50 border-yellow-300' : 'bg-gray-50 border-gray-200' }}">
                <div class="text-2xl mb-2">{{ $badge->icon ?? '🏅' }}</div>
                <h3 class="font-semibold">{{ $badge->name }}</h3>
                <p class="text-sm text-gray-600">{{ $badge->description }}</p>
                @if(in_array($badge->id, $earned))
                    <span class="text-xs text-green-600 font-medium">Obtenu</span>
                @else
                    <span class="text-xs text-gray-500">{{ $badge->points_required }} pts requis</span>
                @endif
            </div>
        @endforeach
    </div>
</div>
