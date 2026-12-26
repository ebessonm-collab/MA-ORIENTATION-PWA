<div class="page-wrap space-y-6">
    <x-photo-banner
        image="images/auth-campus.webp"
        alt="Élèves d'un établissement scolaire partenaire"
        eyebrow="Administration"
        title="Gestion des utilisateurs"
        subtitle="Créez, recherchez et attribuez les rôles des comptes."
    />

    @if (session()->has('success'))
        <div class="flash-success">{{ session('success') }}</div>
    @endif
    @if (session()->has('error'))
        <div class="mb-6 p-4 bg-rose-50 text-rose-800 border border-rose-100 rounded-xl">{{ session('error') }}</div>
    @endif

    <div class="flex flex-col lg:flex-row gap-3 lg:items-center lg:justify-between">
        <div class="flex flex-col sm:flex-row gap-3 flex-1">
            <input type="search" wire:model.live.debounce.300ms="search" placeholder="Rechercher un nom, email ou matricule" class="w-full">
            <select wire:model.live="roleFilter" class="sm:w-48">
                <option value="">Tous les rôles</option>
                <option value="eleve">Élève</option>
                <option value="parent">Parent</option>
                <option value="conseiller">Conseiller</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        <button type="button" wire:click="create" class="btn-accent">+ Créer une entrée</button>
    </div>

    <div class="card overflow-x-auto">
        <table class="table-clean">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Matricule</th>
                    <th>Rôle</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($users as $user)
                    <tr>
                        <td class="font-medium text-navy">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->matricule ?? '—' }}</td>
                        <td>
                            @foreach($user->roles as $role)
                                <span class="badge-info mr-1">{{ $role->name }}</span>
                            @endforeach
                        </td>
                        <td class="whitespace-nowrap">
                            <button type="button" wire:click="edit({{ $user->id }})" class="text-sm text-brand mr-3">Modifier</button>
                            <button type="button" wire:click="delete({{ $user->id }})" wire:confirm="Supprimer cet utilisateur ?" class="text-sm text-rose-600">Supprimer</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-4">{{ $users->links() }}</div>
    </div>

    @if($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy/50">
            <div class="card w-full max-w-lg p-6 max-h-[90vh] overflow-y-auto">
                <h2 class="text-lg font-semibold text-navy mb-4">{{ $editingId ? 'Modifier l\'utilisateur' : 'Créer un utilisateur' }}</h2>
                <form wire:submit.prevent="save" class="space-y-3">
                    <input type="text" wire:model="name" placeholder="Nom" class="w-full">
                    @error('name') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
                    <input type="email" wire:model="email" placeholder="Email" class="w-full">
                    @error('email') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
                    <input type="text" wire:model="matricule" placeholder="Matricule (élève)" class="w-full">
                    <input type="text" wire:model="phone" placeholder="Téléphone" class="w-full">
                    <input type="text" wire:model="school_name" placeholder="Établissement" class="w-full">
                    <select wire:model="role" class="w-full">
                        <option value="eleve">Élève</option>
                        <option value="parent">Parent</option>
                        <option value="conseiller">Conseiller</option>
                        <option value="admin">Admin</option>
                    </select>
                    <input type="password" wire:model="password" placeholder="{{ $editingId ? 'Nouveau mot de passe (optionnel)' : 'Mot de passe' }}" class="w-full">
                    @error('password') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" wire:click="closeForm" class="btn-secondary">Fermer</button>
                        <button type="submit" class="btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
