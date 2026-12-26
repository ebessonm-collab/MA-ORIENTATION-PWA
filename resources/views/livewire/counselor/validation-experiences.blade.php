<div class="max-w-5xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Validation des expériences CAP PARCOURS</h1>

    @if (session()->has('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif

    @forelse($pending as $exp)
        <div class="bg-white rounded-xl shadow p-6 mb-4">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-lg font-semibold">{{ $exp->title }}</h3>
                    <p class="text-sm text-gray-500">Élève : {{ $exp->user->name }}</p>
                    <p class="mt-2 text-gray-700">{{ $exp->description }}</p>
                    <div class="mt-2 flex flex-wrap gap-1">
                        @foreach($exp->skills as $skill)
                            <span class="text-xs bg-gray-100 px-2 py-1 rounded">{{ $skill->name }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <textarea wire:model="comment" placeholder="Commentaire (optionnel)" rows="2"
                          class="w-full rounded border-gray-300 mb-3"></textarea>
                <div class="flex gap-3">
                    <button wire:click="validateExperience({{ $exp->id }})"
                            class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                        Valider
                    </button>
                    <button wire:click="rejectExperience({{ $exp->id }})"
                            class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                        Rejeter
                    </button>
                </div>
            </div>
        </div>
    @empty
        <p class="text-gray-500">Aucune expérience en attente de validation.</p>
    @endforelse
</div>
