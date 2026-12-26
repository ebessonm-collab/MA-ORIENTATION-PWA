<div class="max-w-md mx-auto mt-12 p-8 bg-white rounded-xl shadow">
    <h1 class="text-2xl font-bold mb-6 text-center">Créer un compte</h1>

    <form wire:submit.prevent="register" class="space-y-4">
        <div>
            <label class="block text-sm font-medium mb-1">Nom complet</label>
            <input type="text" wire:model="name" class="w-full rounded border-gray-300" required>
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" wire:model="email" class="w-full rounded border-gray-300" required>
            @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Matricule (optionnel, pour les élèves)</label>
            <input type="text" wire:model="matricule" class="w-full rounded border-gray-300" placeholder="Ex: 2024-ABJ-12345">
            @error('matricule') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Téléphone</label>
            <input type="text" wire:model="phone" class="w-full rounded border-gray-300">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Je suis</label>
            <select wire:model.live="role" class="w-full rounded border-gray-300">
                <option value="eleve">Élève</option>
                <option value="parent">Parent</option>
            </select>
        </div>

        @if($role === 'parent')
            <div>
                <label class="block text-sm font-medium mb-1">Matricule de votre enfant (optionnel)</label>
                <input type="text" wire:model="student_matricule" class="w-full rounded border-gray-300" 
                       placeholder="Matricule de l'élève à lier">
                <p class="text-xs text-gray-500 mt-1">Si votre enfant a déjà un compte, entrez son matricule pour lier les comptes.</p>
            </div>
        @endif

        <div>
            <label class="block text-sm font-medium mb-1">Mot de passe</label>
            <input type="password" wire:model="password" class="w-full rounded border-gray-300" required>
            @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Confirmer le mot de passe</label>
            <input type="password" wire:model="password_confirmation" class="w-full rounded border-gray-300" required>
        </div>

        <button type="submit" class="w-full py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
            Créer mon compte
        </button>
    </form>

    <p class="text-center mt-4 text-sm">
        Déjà un compte ? <a href="{{ route('login') }}" class="text-blue-600">Se connecter</a>
    </p>
</div>
