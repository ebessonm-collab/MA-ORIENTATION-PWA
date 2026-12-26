<div class="card p-8">
    <h1 class="text-2xl font-bold text-navy text-center">Créer un compte</h1>
    <p class="text-center text-sm text-slate-500 mt-2 mb-6">Rejoins MA-ORIENTATION pour construire ton parcours.</p>

    <form wire:submit.prevent="register" class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-navy mb-1">Nom complet</label>
            <input type="text" wire:model="name" class="w-full" required>
            @error('name') <span class="text-rose-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-navy mb-1">Email</label>
            <input type="email" wire:model="email" class="w-full" required>
            @error('email') <span class="text-rose-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-navy mb-1">Matricule (optionnel, pour les élèves)</label>
            <input type="text" wire:model="matricule" class="w-full" placeholder="Ex: 2024-ABJ-12345">
            @error('matricule') <span class="text-rose-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-navy mb-1">Téléphone</label>
            <input type="text" wire:model="phone" class="w-full">
        </div>

        <div>
            <label class="block text-sm font-medium text-navy mb-1">Je suis</label>
            <select wire:model.live="role" class="w-full">
                <option value="eleve">Élève</option>
                <option value="parent">Parent</option>
            </select>
        </div>

        @if($role === 'parent')
            <div>
                <label class="block text-sm font-medium text-navy mb-1">Matricule de votre enfant (optionnel)</label>
                <input type="text" wire:model="student_matricule" class="w-full"
                       placeholder="Matricule de l'élève à lier">
                <p class="text-xs text-slate-500 mt-1">Si votre enfant a déjà un compte, entrez son matricule pour lier les comptes.</p>
            </div>
        @endif

        <div>
            <label class="block text-sm font-medium text-navy mb-1">Mot de passe</label>
            <input type="password" wire:model="password" class="w-full" required>
            @error('password') <span class="text-rose-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-navy mb-1">Confirmer le mot de passe</label>
            <input type="password" wire:model="password_confirmation" class="w-full" required>
        </div>

        <button type="submit" class="btn-primary w-full py-3">
            Créer mon compte
        </button>
    </form>

    <p class="text-center mt-4 text-sm text-slate-600">
        Déjà un compte ? <a href="{{ route('login') }}" class="text-brand">Se connecter</a>
    </p>
    <p class="text-center mt-2 text-sm">
        <a href="{{ url('/') }}" class="text-slate-500 hover:text-brand">← Retour à l'accueil</a>
    </p>
</div>
