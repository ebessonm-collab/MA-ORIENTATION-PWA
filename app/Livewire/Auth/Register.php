<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;

class Register extends Component
{
    public $name = '';
    public $email = '';
    public $matricule = '';
    public $phone = '';
    public $password = '';
    public $password_confirmation = '';
    public $role = 'eleve';
    public $student_matricule = '';

    public function register()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'matricule' => 'nullable|string|unique:users,matricule',
            'phone' => 'nullable|string',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:eleve,parent',
            'student_matricule' => 'nullable|string',
        ]);

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'matricule' => $this->matricule ?: null,
            'phone' => $this->phone,
            'password' => $this->password,
        ]);

        Role::firstOrCreate(['name' => $this->role, 'guard_name' => 'web']);
        $user->assignRole($this->role);
        session()->regenerate();

        // Demande de liaison (en attente de vérification)
        if ($this->role === 'parent' && $this->student_matricule) {
            $student = User::where('matricule', $this->student_matricule)
                ->whereHas('roles', fn($q) => $q->where('name', 'eleve'))
                ->first();

            if ($student) {
                $user->children()->attach($student->id, [
                    'status' => 'en_attente',
                    'requested_at' => now(),
                ]);
            }
        }

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    public function render()
    {
        return view('livewire.auth.register')->layout('layouts.guest');
    }
}
