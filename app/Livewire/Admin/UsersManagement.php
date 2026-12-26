<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use Spatie\Permission\Models\Role;

class UsersManagement extends Component
{
    public function render()
    {
        $users = User::with('roles')->latest()->get();
        return view('livewire.admin.users-management', compact('users'));
    }
}
