<div class="max-w-4xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Mon CAP PARCOURS</h1>

    @if (session()->has('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow p-6 mb-8">
        <h2 class="text-lg font-semibold mb-4">Ajouter une expérience</h2>
        <form wire:submit.prevent="save" class="space-y-4">
            <input type="text" wire:model="title" placeholder="Titre de l'expérience"
                   class="w-full rounded border-gray-300">
            <textarea wire:model="description" placeholder="Description" rows="3"
                      class="w-full rounded border-gray-300"></textarea>
            <select wire:model="type" class="w-full rounded border-gray-300">
                <option value="scolaire">Scolaire</option>
                <option value="extra">Extra-scolaire</option>
                <option value="stage">Stage</option>
                <option value="projet">Projet</option>
            </select>
            <div>
                <label class="block text-sm font-medium mb-2">Compétences mobilisées</label>
                <div class="grid grid-cols-2 gap-2">
                    @foreach($skills as $skill)
                        <label class="flex items-center gap-2">
                            <input type="checkbox" wire:model="selectedSkills" value="{{ $skill->id }}">
                            {{ $skill->name }}
                        </label>
                    @endforeach
                </div>
            </div>
            <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                Ajouter
            </button>
        </form>
    </div>

    <div class="space-y-4">
        @foreach($experiences as $exp)
            <div class="bg-white rounded-xl shadow p-5">
                <div class="flex justify-between">
                    <h3 class="font-semibold text-lg">{{ $exp->title }}</h3>
                    <span class="text-sm px-3 py-1 rounded-full
                        @if($exp->status === 'validated') bg-green-100 text-green-800
                        @elseif($exp->status === 'rejected') bg-red-100 text-red-800
                        @else bg-yellow-100 text-yellow-800 @endif">
                        {{ ucfirst($exp->status) }}
                    </span>
                </div>
                <p class="text-gray-600 mt-2">{{ $exp->description }}</p>
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach($exp->skills as $skill)
                        <span class="text-xs bg-gray-100 px-2 py-1 rounded">{{ $skill->name }}</span>
                    @endforeach
                </div>
                @if($exp->counselor_comment)
                    <p class="mt-3 text-sm text-blue-700"><strong>Commentaire conseiller :</strong> {{ $exp->counselor_comment }}</p>
                @endif
            </div>
        @endforeach
    </div>
</div>
