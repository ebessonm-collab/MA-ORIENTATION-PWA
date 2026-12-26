<?php

namespace App\Livewire\Parent;

use App\Services\StudentInsight;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Dashboard extends Component
{
    public $selectedChildId = null;

    public function mount(): void
    {
        $children = $this->linkedChildren();
        $this->selectedChildId = $children->first()?->id;
    }

    public function selectChild($id): void
    {
        $child = $this->linkedChildren()->firstWhere('id', (int) $id);
        if ($child) {
            $this->selectedChildId = $child->id;
        }
    }

    public function render()
    {
        $children = $this->linkedChildren();
        $pending = Auth::user()->children()->wherePivot('status', 'en_attente')->get();
        $child = $children->firstWhere('id', (int) $this->selectedChildId) ?? $children->first();
        $insight = $child ? StudentInsight::dashboard($child) : null;

        return view('livewire.parent.dashboard', compact('children', 'pending', 'child', 'insight'));
    }

    private function linkedChildren()
    {
        return Auth::user()->children()->wherePivot('status', 'validee')->orderBy('users.id')->get();
    }
}
