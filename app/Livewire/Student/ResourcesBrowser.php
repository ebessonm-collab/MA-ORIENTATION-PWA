<?php

namespace App\Livewire\Student;

use Livewire\Component;
use App\Models\Resource;

class ResourcesBrowser extends Component
{
    public $search = '';
    public $category = '';

    public function render()
    {
        $query = Resource::where('is_published', true);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->category) {
            $query->where('category', $this->category);
        }

        $resources = $query->latest()->get();

        return view('livewire.student.resources-browser', compact('resources'));
    }
}
