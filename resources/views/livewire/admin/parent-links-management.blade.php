<div class="max-w-6xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Validation des liaisons parent–élève</h1>

    @if (session()->has('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left">Parent</th>
                    <th class="px-4 py-3 text-left">Élève</th>
                    <th class="px-4 py-3 text-left">Statut</th>
                    <th class="px-4 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($links as $link)
                    <tr>
                        <td class="px-4 py-3">{{ $link->parent_name }}<br><span class="text-xs text-gray-500">{{ $link->parent_email }}</span></td>
                        <td class="px-4 py-3">{{ $link->student_name }}<br><span class="text-xs text-gray-500">{{ $link->student_matricule }}</span></td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded text-xs
                                @if($link->status === 'validee') bg-green-100 text-green-800
                                @elseif($link->status === 'refusee') bg-red-100 text-red-800
                                @else bg-yellow-100 text-yellow-800 @endif">
                                {{ $link->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            @if($link->status === 'en_attente')
                                <div class="flex gap-2 items-center">
                                    <button wire:click="validateLink({{ $link->parent_id }}, {{ $link->student_id }})"
                                            class="px-3 py-1 bg-green-600 text-white text-xs rounded">Valider</button>
                                    <input type="text" wire:model="comment" placeholder="Motif refus" class="text-xs rounded border-gray-300 w-32">
                                    <button wire:click="rejectLink({{ $link->parent_id }}, {{ $link->student_id }})"
                                            class="px-3 py-1 bg-red-600 text-white text-xs rounded">Refuser</button>
                                </div>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
