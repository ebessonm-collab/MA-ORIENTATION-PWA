<div class="page-wrap">
    <div class="mb-6">
        <h1 class="page-title">Journal d’audit</h1>
        <p class="page-subtitle">Historique des actions sensibles de la plateforme.</p>
    </div>

    <div class="card overflow-x-auto">
        <table class="table-clean">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Utilisateur</th>
                    <th>Action</th>
                    <th>Détails</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($logs as $log)
                    <tr>
                        <td class="whitespace-nowrap">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $log->user?->name ?? 'Système' }}</td>
                        <td class="font-medium text-navy">{{ $log->action }}</td>
                        <td class="text-xs text-slate-500">{{ json_encode($log->details) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">Aucun log pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
