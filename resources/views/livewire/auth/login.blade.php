<div class="max-w-md mx-auto mt-12 p-8 bg-white rounded-xl shadow">
    <h1 class="text-2xl font-bold mb-2 text-center">Connexion</h1>
    <p class="text-center text-sm text-gray-500 mb-6">Email ou matricule (élèves)</p>

    <form wire:submit.prevent="login" class="space-y-4">
        <div>
            <label class="block text-sm font-medium mb-1">Email ou Matricule</label>
            <input type="text" wire:model="identifier" class="w-full rounded border-gray-300" 
                   placeholder="email@exemple.com ou 2024-ABJ-12345" required>
            @error('identifier') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Mot de passe</label>
            <input type="password" wire:model="password" class="w-full rounded border-gray-300" required>
            @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" wire:model="remember">
                Se souvenir de moi
            </label>
            <a href="{{ route('password.request') }}" class="text-sm text-blue-600">Mot de passe oublié ?</a>
        </div>

        <button type="submit" class="w-full py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
            Se connecter
        </button>
    </form>

    <p class="text-center mt-6 text-sm">
        Pas encore de compte ? <a href="{{ route('register') }}" class="text-blue-600 font-medium">Créer un compte</a>
    </p>
</div>
