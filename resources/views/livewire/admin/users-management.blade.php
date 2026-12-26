<div class="page-wrap">
    <div class="mb-6">
        <h1 class="page-title">Gestion des utilisateurs</h1>
        <p class="page-subtitle">Consultez les comptes et leurs rôles.</p>
    </div>

    <div class="card overflow-hidden">
        <table class="table-clean">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Rôles</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($users as $user)
                    <tr>
                        <td class="font-medium text-navy">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @foreach($user->roles as $role)
                                <span class="badge-info mr-1">{{ $role->name }}</span>
                            @endforeach
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
