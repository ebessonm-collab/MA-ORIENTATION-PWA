<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

class UsersManagement extends Component
{
    use WithPagination;

    public $search = '';

    public $roleFilter = '';

    public $showForm = false;

    public $editingId = null;

    public $name = '';

    public $email = '';

    public $matricule = '';

    public $phone = '';

    public $school_name = '';

    public $password = '';

    public $role = 'eleve';

    protected $paginationTheme = 'tailwind';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingRoleFilter(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit($id): void
    {
        $user = User::with('roles')->findOrFail($id);
        $this->editingId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->matricule = $user->matricule ?? '';
        $this->phone = $user->phone ?? '';
        $this->school_name = $user->school_name ?? '';
        $this->password = '';
        $this->role = $user->roles->first()?->name ?? 'eleve';
        $this->showForm = true;
    }

    public function save(): void
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($this->editingId)],
            'matricule' => ['nullable', 'string', 'max:50', Rule::unique('users', 'matricule')->ignore($this->editingId)],
            'phone' => 'nullable|string|max:30',
            'school_name' => 'nullable|string|max:255',
            'role' => 'required|in:eleve,parent,conseiller,admin',
        ];

        if (! $this->editingId) {
            $rules['password'] = 'required|string|min:6';
        } elseif ($this->password) {
            $rules['password'] = 'string|min:6';
        }

        $this->validate($rules);

        $payload = [
            'name' => $this->name,
            'email' => $this->email,
            'matricule' => $this->matricule ?: null,
            'phone' => $this->phone ?: null,
            'school_name' => $this->school_name ?: null,
        ];

        if ($this->password) {
            $payload['password'] = $this->password;
        }

        if ($this->editingId) {
            $user = User::findOrFail($this->editingId);
            $user->update($payload);
            $user->syncRoles([$this->role]);
            AuditLog::record('user_updated', $user, ['role' => $this->role]);
            session()->flash('success', 'Utilisateur mis à jour.');
        } else {
            $payload['password'] = $this->password;
            $user = User::create($payload);
            $user->syncRoles([$this->role]);
            AuditLog::record('user_created', $user, ['role' => $this->role]);
            session()->flash('success', 'Utilisateur créé.');
        }

        $this->resetForm();
    }

    public function delete($id): void
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            session()->flash('error', 'Vous ne pouvez pas supprimer votre propre compte.');

            return;
        }

        AuditLog::record('user_deleted', $user, ['email' => $user->email]);
        $user->delete();
        session()->flash('success', 'Utilisateur supprimé.');
    }

    public function closeForm(): void
    {
        $this->resetForm();
    }

    public function render()
    {
        $users = User::with('roles')
            ->when($this->search, function ($query) {
                $search = '%'.$this->search.'%';
                $query->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', $search)
                        ->orWhere('email', 'like', $search)
                        ->orWhere('matricule', 'like', $search);
                });
            })
            ->when($this->roleFilter, fn ($query) => $query->role($this->roleFilter))
            ->latest()
            ->paginate(12);

        $roles = Role::orderBy('name')->get();

        return view('livewire.admin.users-management', compact('users', 'roles'));
    }

    private function resetForm(): void
    {
        $this->reset(['showForm', 'editingId', 'name', 'email', 'matricule', 'phone', 'school_name', 'password']);
        $this->role = 'eleve';
        $this->resetValidation();
    }
}
