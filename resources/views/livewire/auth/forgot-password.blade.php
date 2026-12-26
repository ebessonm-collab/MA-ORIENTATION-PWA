<div class="card p-8">
    <h1 class="text-2xl font-bold text-navy text-center mb-6">Mot de passe oublié</h1>

    @if($status)
        <div class="flash-success">{{ $status }}</div>
    @endif

    <form wire:submit.prevent="sendResetLink" class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-navy mb-1">Votre email</label>
            <input type="email" wire:model="email" class="w-full" required>
            @error('email') <span class="text-rose-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="btn-primary w-full py-3">
            Envoyer le lien de réinitialisation
        </button>
    </form>

    <p class="text-center mt-4 text-sm">
        <a href="{{ route('login') }}" class="text-brand">Retour à la connexion</a>
    </p>
</div>
