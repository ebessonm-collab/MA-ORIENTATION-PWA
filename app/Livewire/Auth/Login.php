<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class Login extends Component
{
    public $identifier = ''; // email ou matricule
    public $password = '';
    public $remember = false;

    public function login()
    {
        $this->validate([
            'identifier' => 'required|string',
            'password' => 'required|string',
        ]);

        // Chercher par email ou par matricule
        $user = User::where('email', $this->identifier)
            ->orWhere('matricule', $this->identifier)
            ->first();

        if (!$user || !Hash::check($this->password, $user->password)) {
            $this->addError('identifier', 'Identifiant ou mot de passe incorrect.');
            return;
        }

        Auth::login($user, $this->remember);
        session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
