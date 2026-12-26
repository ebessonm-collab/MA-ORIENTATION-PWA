<div class="max-w-5xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Établissements & Filières en Côte d'Ivoire</h1>

    <div class="flex gap-4 mb-6">
        <input type="text" wire:model.live="search" placeholder="Rechercher un établissement..." class="flex-1 rounded border-gray-300">
        <select wire:model.live="city" class="rounded border-gray-300">
            <option value="">Toutes les villes</option>
            @foreach($cities as $c)
                <option value="{{ $c }}">{{ $c }}</option>
            @endforeach
        </select>
    </div>

    <div class="space-y-6">
        @foreach($establishments as $est)
            <div class="bg-white rounded-xl shadow p-5">
                <h2 class="text-xl font-semibold">{{ $est->name }}</h2>
                <p class="text-sm text-gray-500">{{ $est->city }} — {{ $est->type }}</p>
                <div class="mt-3 space-y-2">
                    @foreach($est->programs as $prog)
                        <div class="flex justify-between text-sm border-t pt-2">
                            <span>{{ $prog->name }} ({{ $prog->level }})</span>
                            <span class="text-gray-600">Moy. min. {{ $prog->min_average ?? '—' }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
