<div class="max-w-md mx-auto mt-12 p-8 bg-white rounded-xl shadow">
    <h1 class="text-2xl font-bold mb-6 text-center">Mot de passe oublié</h1>

    @if($status)
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ $status }}</div>
    @endif

    <form wire:submit.prevent="sendResetLink" class="space-y-4">
        <div>
            <label class="block text-sm font-medium mb-1">Votre email</label>
            <input type="email" wire:model="email" class="w-full rounded border-gray-300" required>
            @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="w-full py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            Envoyer le lien de réinitialisation
        </button>
    </form>

    <p class="text-center mt-4 text-sm">
        <a href="{{ route('login') }}" class="text-blue-600">Retour à la connexion</a>
    </p>
</div>
