<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use App\Models\Resource;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class ResourcesManagement extends Component
{
    use WithPagination;

    public $search = '';

    public $typeFilter = '';

    public $categoryFilter = '';

    public $showForm = false;

    public $editingId = null;

    public $title = '';

    public $description = '';

    public $type = 'document';

    public $category = 'orientation';

    public $url = '';

    public $is_published = true;

    protected $paginationTheme = 'tailwind';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingTypeFilter(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter(): void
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
        $resource = Resource::findOrFail($id);
        $this->editingId = $resource->id;
        $this->title = $resource->title;
        $this->description = $resource->description ?? '';
        $this->type = $resource->type;
        $this->category = $resource->category ?? 'orientation';
        $this->url = $resource->url ?? '';
        $this->is_published = (bool) $resource->is_published;
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:document,video,link,article',
            'category' => 'nullable|string',
            'url' => 'nullable|url',
        ]);

        $payload = [
            'title' => $this->title,
            'description' => $this->description,
            'type' => $this->type,
            'category' => $this->category,
            'url' => $this->url ?: null,
            'is_published' => (bool) $this->is_published,
        ];

        if ($this->editingId) {
            $resource = Resource::findOrFail($this->editingId);
            $resource->update($payload);
            AuditLog::record('resource_updated', $resource);
            session()->flash('success', 'Ressource mise à jour.');
        } else {
            $resource = Resource::create($payload + ['created_by' => Auth::id()]);
            AuditLog::record('resource_created', $resource);
            session()->flash('success', 'Ressource ajoutée avec succès.');
        }

        $this->resetForm();
    }

    public function delete($id): void
    {
        $resource = Resource::findOrFail($id);
        AuditLog::record('resource_deleted', $resource, ['title' => $resource->title]);
        $resource->delete();
        session()->flash('success', 'Ressource supprimée.');
    }

    public function closeForm(): void
    {
        $this->resetForm();
    }

    public function render()
    {
        $resources = Resource::query()
            ->when($this->search, function ($query) {
                $search = '%'.$this->search.'%';
                $query->where(function ($inner) use ($search) {
                    $inner->where('title', 'like', $search)
                        ->orWhere('description', 'like', $search);
                });
            })
            ->when($this->typeFilter, fn ($query) => $query->where('type', $this->typeFilter))
            ->when($this->categoryFilter, fn ($query) => $query->where('category', $this->categoryFilter))
            ->latest()
            ->paginate(12);

        return view('livewire.admin.resources-management', compact('resources'));
    }

    private function resetForm(): void
    {
        $this->reset(['showForm', 'editingId', 'title', 'description', 'url']);
        $this->type = 'document';
        $this->category = 'orientation';
        $this->is_published = true;
        $this->resetValidation();
    }
}
