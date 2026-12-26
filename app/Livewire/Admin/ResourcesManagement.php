<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Resource;
use Illuminate\Support\Facades\Auth;

class ResourcesManagement extends Component
{
    public $title = '';
    public $description = '';
    public $type = 'document';
    public $category = 'orientation';
    public $url = '';

    public function save()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:document,video,link,article',
            'category' => 'nullable|string',
            'url' => 'nullable|url',
        ]);

        Resource::create([
            'title' => $this->title,
            'description' => $this->description,
            'type' => $this->type,
            'category' => $this->category,
            'url' => $this->url,
            'created_by' => Auth::id(),
            'is_published' => true,
        ]);

        $this->reset(['title', 'description', 'type', 'category', 'url']);
        session()->flash('success', 'Ressource ajoutée avec succès.');
    }

    public function delete($id)
    {
        Resource::findOrFail($id)->delete();
        session()->flash('success', 'Ressource supprimée.');
    }

    public function render()
    {
        $resources = Resource::latest()->get();
        return view('livewire.admin.resources-management', compact('resources'));
    }
}
