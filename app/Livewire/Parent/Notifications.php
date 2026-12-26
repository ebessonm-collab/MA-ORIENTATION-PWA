<?php

namespace App\Livewire\Parent;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Notifications extends Component
{
    public $filter = 'all';

    public function markAsRead($id): void
    {
        Auth::user()->notifications()->where('id', $id)->update(['read_at' => now()]);
    }

    public function markAllAsRead(): void
    {
        Auth::user()->unreadNotifications()->update(['read_at' => now()]);
    }

    public function render()
    {
        $query = Auth::user()->notifications()->latest();

        if ($this->filter === 'unread') {
            $query->whereNull('read_at');
        } elseif ($this->filter !== 'all') {
            $query->where('data->type', $this->filter);
        }

        $notifications = $query->take(50)->get();
        $unreadCount = Auth::user()->unreadNotifications()->count();

        return view('livewire.parent.notifications', compact('notifications', 'unreadCount'));
    }
}
