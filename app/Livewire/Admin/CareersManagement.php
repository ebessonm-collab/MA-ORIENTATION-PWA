<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use App\Models\Career;
use Livewire\Component;
use Livewire\WithPagination;

class CareersManagement extends Component
{
    use WithPagination;

    public $search = '';

    public $domain = '';

    public $series = '';

    public $showForm = false;

    public $editingId = null;

    public $name = '';

    public $description = '';

    public $domainName = '';

    public $level_required = '';

    public $series_recommended = '';

    public $skills = '';

    public $outlook = '';

    protected $paginationTheme = 'tailwind';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingDomain(): void
    {
        $this->resetPage();
    }

    public function updatingSeries(): void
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
        $career = Career::findOrFail($id);
        $this->editingId = $career->id;
        $this->name = $career->name;
        $this->description = $career->description ?? '';
        $this->domainName = $career->domain ?? '';
        $this->level_required = $career->level_required ?? '';
        $this->series_recommended = $career->series_recommended ?? '';
        $this->skills = $career->skills ?? '';
        $this->outlook = $career->outlook ?? '';
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'domainName' => 'nullable|string|max:100',
            'level_required' => 'nullable|string|max:50',
            'series_recommended' => 'nullable|string|max:50',
            'skills' => 'nullable|string',
            'outlook' => 'nullable|string',
        ]);

        $payload = [
            'name' => $this->name,
            'description' => $this->description ?: null,
            'domain' => $this->domainName ?: null,
            'level_required' => $this->level_required ?: null,
            'series_recommended' => $this->series_recommended ?: null,
            'skills' => $this->skills ?: null,
            'outlook' => $this->outlook ?: null,
        ];

        if ($this->editingId) {
            $career = Career::findOrFail($this->editingId);
            $career->update($payload);
            AuditLog::record('career_updated', $career);
            session()->flash('success', 'Métier mis à jour.');
        } else {
            $career = Career::create($payload);
            AuditLog::record('career_created', $career);
            session()->flash('success', 'Métier créé.');
        }

        $this->resetForm();
    }

    public function delete($id): void
    {
        $career = Career::findOrFail($id);
        AuditLog::record('career_deleted', $career, ['name' => $career->name]);
        $career->delete();
        session()->flash('success', 'Métier supprimé.');
    }

    public function closeForm(): void
    {
        $this->resetForm();
    }

    public function render()
    {
        $careers = Career::query()
            ->when($this->search, function ($query) {
                $search = '%'.$this->search.'%';
                $query->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', $search)
                        ->orWhere('description', 'like', $search)
                        ->orWhere('skills', 'like', $search);
                });
            })
            ->when($this->domain, fn ($query) => $query->where('domain', $this->domain))
            ->when($this->series, fn ($query) => $query->where('series_recommended', 'like', '%'.$this->series.'%'))
            ->orderBy('name')
            ->paginate(12);

        $domains = Career::query()->whereNotNull('domain')->distinct()->orderBy('domain')->pluck('domain');

        return view('livewire.admin.careers-management', compact('careers', 'domains'));
    }

    private function resetForm(): void
    {
        $this->reset([
            'showForm', 'editingId', 'name', 'description', 'domainName',
            'level_required', 'series_recommended', 'skills', 'outlook',
        ]);
        $this->resetValidation();
    }
}
