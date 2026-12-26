<?php

namespace App\Livewire\Parent;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Notifications extends Component
{
    public function markAsRead($id)
    {
        Auth::user()->notifications()->where('id', $id)->update(['read_at' => now()]);
    }

    public function render()
    {
        $notifications = Auth::user()->notifications()->latest()->take(20)->get();
        return view('livewire.parent.notifications', compact('notifications'));
    }
}
