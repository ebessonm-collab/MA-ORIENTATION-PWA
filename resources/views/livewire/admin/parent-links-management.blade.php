<div class="page-wrap">
    <x-photo-banner
        image="images/role-parent-eleve.webp"
        alt="Parent et élève travaillant ensemble"
        eyebrow="Administration"
        title="Validation des liaisons parent–élève"
        subtitle="Validez ou refusez les demandes de liaison."
    />

    @if (session()->has('success'))
        <div class="flash-success">{{ session('success') }}</div>
    @endif

    <div class="card overflow-x-auto">
        <table class="table-clean">
            <thead>
                <tr>
                    <th>Parent</th>
                    <th>Élève</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($links as $link)
                    <tr>
                        <td>{{ $link->parent_name }}<br><span class="text-xs text-slate-400">{{ $link->parent_email }}</span></td>
                        <td>{{ $link->student_name }}<br><span class="text-xs text-slate-400">{{ $link->student_matricule }}</span></td>
                        <td>
                            <span class="{{ $link->status === 'validee' ? 'badge-success' : ($link->status === 'refusee' ? 'badge-danger' : 'badge-warning') }}">
                                {{ $link->status }}
                            </span>
                        </td>
                        <td>
                            @if($link->status === 'en_attente')
                                <div class="flex flex-wrap gap-2 items-center">
                                    <button wire:click="validateLink({{ $link->parent_id }}, {{ $link->student_id }})" class="px-3 py-1 bg-emerald-600 text-white text-xs rounded-lg">Valider</button>
                                    <input type="text" wire:model="comment" placeholder="Motif refus" class="text-xs w-32">
                                    <button wire:click="rejectLink({{ $link->parent_id }}, {{ $link->student_id }})" class="px-3 py-1 bg-rose-600 text-white text-xs rounded-lg">Refuser</button>
                                </div>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
