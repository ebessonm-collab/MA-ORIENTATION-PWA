<div class="page-wrap">
    <x-photo-banner
        image="images/feature-suivi-scolaire.webp"
        alt="Élève suivant ses résultats scolaires sur ordinateur"
        eyebrow="Suivi scolaire"
        title="Mon suivi scolaire"
        subtitle="Ajoute tes notes avec les coefficients MENA pour calculer ta moyenne."
    />

    <div class="card p-6">
        @if (session()->has('success'))
            <div class="flash-success">{{ session('success') }}</div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <div>
                <label class="block text-sm font-medium text-navy mb-1">Année scolaire</label>
                <input type="text" wire:model="academicYear" class="w-full">
            </div>
            <div>
                <label class="block text-sm font-medium text-navy mb-1">Niveau</label>
                <select wire:model.live="level" class="w-full">
                    <option value="">Choisir...</option>
                    @foreach($levels as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-navy mb-1">Série</label>
                <select wire:model.live="seriesCode" class="w-full" @if(empty($seriesOptions)) disabled @endif>
                    <option value="">Choisir...</option>
                    @foreach($seriesOptions as $serie)
                        <option value="{{ $serie->code }}">{{ $serie->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-navy mb-1">Trimestre</label>
                <select wire:model="trimester" class="w-full">
                    <option value="1">1er Trimestre</option>
                    <option value="2">2ème Trimestre</option>
                    <option value="3">3ème Trimestre</option>
                </select>
            </div>
        </div>

        @if(count($availableSubjects) > 0)
            <div class="overflow-x-auto">
                <table class="table-clean">
                    <thead>
                        <tr>
                            <th>Matière</th>
                            <th class="text-center">Coefficient</th>
                            <th class="text-center">Note / 20</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($availableSubjects as $subject)
                            <tr class="hover:bg-slate-50">
                                <td class="font-medium text-navy">
                                    {{ $subject['name'] }}
                                    @if($subject['is_optional'])
                                        <span class="text-xs text-slate-400">(Facultatif)</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-blue-700 font-semibold">
                                        {{ $subject['coefficient'] }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <input type="number" step="0.01" min="0" max="20"
                                           wire:model.live="grades.{{ $subject['subject_id'] }}"
                                           class="w-24 text-center" placeholder="—">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6 p-4 bg-blue-50 rounded-xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <p class="text-sm text-blue-600 font-medium">Moyenne générale</p>
                    <p class="text-3xl font-bold text-navy">{{ $average !== null ? $average . ' / 20' : '—' }}</p>
                </div>
                <button wire:click="save" class="btn-primary">Enregistrer mes résultats</button>
            </div>
        @else
            <div class="text-center py-12 text-slate-500">
                <p>Sélectionnez un niveau et une série pour afficher les matières.</p>
            </div>
        @endif
    </div>
</div>
