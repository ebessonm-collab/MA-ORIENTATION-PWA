<div class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow-sm">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Ajouter mes résultats</h2>

    @if (session()->has('success'))
        <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Année scolaire</label>
            <input type="text" wire:model="academicYear"
                   class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Niveau</label>
            <select wire:model.live="level"
                    class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                <option value="">Choisir...</option>
                @foreach($levels as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Série</label>
            <select wire:model.live="seriesCode"
                    class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                    @if(empty($seriesOptions)) disabled @endif>
                <option value="">Choisir...</option>
                @foreach($seriesOptions as $serie)
                    <option value="{{ $serie->code }}">{{ $serie->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Trimestre</label>
            <select wire:model="trimester"
                    class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                <option value="1">1er Trimestre</option>
                <option value="2">2ème Trimestre</option>
                <option value="3">3ème Trimestre</option>
            </select>
        </div>
    </div>

    @if(count($availableSubjects) > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600 uppercase">
                    <tr>
                        <th class="px-4 py-3">Matière</th>
                        <th class="px-4 py-3 text-center">Coefficient</th>
                        <th class="px-4 py-3 text-center">Note / 20</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($availableSubjects as $subject)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium">
                                {{ $subject['name'] }}
                                @if($subject['is_optional'])
                                    <span class="text-xs text-gray-400">(Facultatif)</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-blue-700 font-semibold">
                                    {{ $subject['coefficient'] }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       max="20"
                                       wire:model.live="grades.{{ $subject['subject_id'] }}"
                                       class="w-24 text-center rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                                       placeholder="—">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6 p-4 bg-blue-50 rounded-xl flex items-center justify-between">
            <div>
                <p class="text-sm text-blue-600 font-medium">Moyenne générale</p>
                <p class="text-3xl font-bold text-blue-800">
                    {{ $average !== null ? $average . ' / 20' : '—' }}
                </p>
            </div>

            <button wire:click="save"
                    class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition">
                Enregistrer mes résultats
            </button>
        </div>
    @else
        <div class="text-center py-12 text-gray-500">
            <p>Sélectionnez un niveau et une série pour afficher les matières.</p>
        </div>
    @endif
</div>
