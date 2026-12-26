<div class="max-w-6xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Affectation des conseillers</h1>

    @if (session()->has('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow p-6 mb-8">
        <h2 class="font-semibold mb-4">Nouvelle affectation</h2>
        <form wire:submit.prevent="assign" class="flex flex-wrap gap-4 items-end">
            <div>
                <label class="block text-sm mb-1">Conseiller</label>
                <select wire:model="counselorId" class="rounded border-gray-300" required>
                    <option value="">Choisir</option>
                    @foreach($counselors as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm mb-1">Élève</label>
                <select wire:model="studentId" class="rounded border-gray-300" required>
                    <option value="">Choisir</option>
                    @foreach($students as $s)
                        <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->matricule ?? 'sans matricule' }})</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Affecter</button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left">Conseiller</th>
                    <th class="px-4 py-3 text-left">Élève</th>
                    <th class="px-4 py-3 text-left">Statut</th>
                    <th class="px-4 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($assignments as $a)
                    <tr>
                        <td class="px-4 py-3">{{ $a->counselor_name }}</td>
                        <td class="px-4 py-3">{{ $a->student_name }} <span class="text-xs text-gray-500">({{ $a->matricule }})</span></td>
                        <td class="px-4 py-3">{{ $a->status }}</td>
                        <td class="px-4 py-3">
                            @if($a->status === 'active')
                                <button wire:click="endAssignment({{ $a->counselor_id }}, {{ $a->student_id }})"
                                        class="text-red-600 text-xs">Terminer</button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
