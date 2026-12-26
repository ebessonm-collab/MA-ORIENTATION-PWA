<div>
    <div class="card p-8">
        <h1 class="text-2xl font-bold text-navy text-center">Connexion</h1>
        <p class="text-center text-sm text-slate-500 mt-2 mb-6">Email ou matricule (élèves)</p>

        <form wire:submit.prevent="login" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-navy mb-1">Email ou Matricule</label>
                <input type="text" wire:model="identifier" class="w-full"
                       placeholder="email@exemple.com ou 2024-ABJ-12345" required>
                @error('identifier') <span class="text-rose-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-navy mb-1">Mot de passe</label>
                <input type="password" wire:model="password" class="w-full" required>
                @error('password') <span class="text-rose-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" wire:model="remember" class="rounded border-slate-300 text-brand focus:ring-brand">
                    Se souvenir de moi
                </label>
                <a href="{{ route('password.request') }}" class="text-sm text-brand whitespace-nowrap">Mot de passe oublié ?</a>
            </div>

            <button type="submit" class="btn-primary w-full py-3">
                Se connecter
            </button>
        </form>

        <p class="text-center mt-6 text-sm text-slate-600">
            Pas encore de compte ? <a href="{{ route('register') }}" class="text-brand font-medium">Créer un compte</a>
        </p>
        <p class="text-center mt-2 text-sm">
            <a href="{{ url('/') }}" class="text-slate-500 hover:text-brand">← Retour à l'accueil</a>
        </p>
    </div>

    <div class="card mt-6 p-5">
        <h2 class="font-semibold text-navy">Accès rapide démonstration</h2>
        <p class="text-sm text-slate-500 mt-1 mb-4">Choisis un rôle pour préremplir les identifiants. Mot de passe commun : <span class="font-medium text-navy">password</span></p>
        <div class="grid grid-cols-2 gap-2">
            <button type="button" wire:click="fillDemo('eleve')" class="btn-secondary text-sm py-2">Élève</button>
            <button type="button" wire:click="fillDemo('parent')" class="btn-secondary text-sm py-2">Parent</button>
            <button type="button" wire:click="fillDemo('conseiller')" class="btn-secondary text-sm py-2">Conseiller</button>
            <button type="button" wire:click="fillDemo('admin')" class="btn-secondary text-sm py-2">Admin</button>
        </div>
        <ul class="mt-4 space-y-1 text-xs text-slate-500">
            <li>Élève : eleve@ma-orientation.ci ou 2024-ABJ-12345</li>
            <li>Parent : parent@ma-orientation.ci</li>
            <li>Conseiller : conseiller@ma-orientation.ci</li>
            <li>Admin : admin@ma-orientation.ci</li>
        </ul>
    </div>
</div>
