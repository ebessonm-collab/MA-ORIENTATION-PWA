<?php

namespace App\Livewire\Student;

use App\Models\Resource;
use Livewire\Component;
use Livewire\WithPagination;

class ResourcesBrowser extends Component
{
    use WithPagination;

    public $search = '';
    public $category = '';
    public $type = '';

    protected $paginationTheme = 'tailwind';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategory(): void
    {
        $this->resetPage();
    }

    public function updatingType(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Resource::where('is_published', true);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%'.$this->search.'%')
                    ->orWhere('description', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->category) {
            $query->where('category', $this->category);
        }

        if ($this->type) {
            $query->where('type', $this->type);
        }

        $resources = $query->latest()->paginate(8);
        $categories = Resource::query()
            ->where('is_published', true)
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('livewire.student.resources-browser', compact('resources', 'categories'));
    }
}
