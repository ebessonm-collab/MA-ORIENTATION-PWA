<div class="page-wrap">
    <x-photo-banner
        image="images/auth-campus.webp"
        alt="Élèves d'un établissement scolaire partenaire"
        eyebrow="Administration"
        title="Gestion des utilisateurs"
        subtitle="Consultez les comptes et leurs rôles."
    />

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
