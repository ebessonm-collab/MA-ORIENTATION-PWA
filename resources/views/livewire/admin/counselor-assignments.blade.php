<div class="page-wrap">
    <x-photo-banner
        image="images/feature-accompagnement.webp"
        alt="Conseiller accompagnant le parcours d'un élève"
        eyebrow="Administration"
        title="Affectation des conseillers"
        subtitle="Associez un conseiller à un élève pour le suivi CAP PARCOURS."
    />

    @if (session()->has('success'))
        <div class="flash-success">{{ session('success') }}</div>
    @endif

    <div class="card p-6 mb-8">
        <h2 class="font-semibold text-navy mb-4">Nouvelle affectation</h2>
        <form wire:submit.prevent="assign" class="flex flex-wrap gap-4 items-end">
            <div>
                <label class="block text-sm mb-1 text-navy">Conseiller</label>
                <select wire:model="counselorId" required>
                    <option value="">Choisir</option>
                    @foreach($counselors as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm mb-1 text-navy">Élève</label>
                <select wire:model="studentId" required>
                    <option value="">Choisir</option>
                    @foreach($students as $s)
                        <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->matricule ?? 'sans matricule' }})</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-primary">Affecter</button>
        </form>
    </div>

    <div class="grid sm:grid-cols-2 gap-3 mb-5">
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Rechercher un conseiller ou un élève" class="w-full">
        <select wire:model.live="statusFilter">
            <option value="">Tous les statuts</option>
            <option value="active">Active</option>
            <option value="ended">Terminée</option>
        </select>
    </div>

    <div class="card overflow-hidden">
        <table class="table-clean">
            <thead>
                <tr>
                    <th>Conseiller</th>
                    <th>Élève</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($assignments as $a)
                    <tr>
                        <td>{{ $a->counselor_name }}</td>
                        <td>{{ $a->student_name }} <span class="text-xs text-slate-400">({{ $a->matricule }})</span></td>
                        <td>
                            <span class="{{ $a->status === 'active' ? 'badge-success' : 'badge bg-slate-100 text-slate-600' }}">{{ $a->status }}</span>
                        </td>
                        <td>
                            @if($a->status === 'active')
                                <button wire:click="endAssignment({{ $a->counselor_id }}, {{ $a->student_id }})" class="text-rose-600 text-xs">Terminer</button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
