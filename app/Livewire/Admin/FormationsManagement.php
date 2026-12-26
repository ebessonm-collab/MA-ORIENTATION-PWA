<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use App\Models\Establishment;
use App\Models\TrainingProgram;
use Livewire\Component;
use Livewire\WithPagination;

class FormationsManagement extends Component
{
    use WithPagination;

    public $search = '';

    public $domain = '';

    public $level = '';

    public $showForm = false;

    public $editingId = null;

    public $name = '';

    public $description = '';

    public $type = '';

    public $domainName = '';

    public $levelName = '';

    public $series_required = '';

    public $institution = '';

    public $establishment_id = '';

    protected $paginationTheme = 'tailwind';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingDomain(): void
    {
        $this->resetPage();
    }

    public function updatingLevel(): void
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
        $training = TrainingProgram::findOrFail($id);
        $this->editingId = $training->id;
        $this->name = $training->name;
        $this->description = $training->description ?? '';
        $this->type = $training->type ?? '';
        $this->domainName = $training->domain ?? '';
        $this->levelName = $training->level ?? '';
        $this->series_required = $training->series_required ?? '';
        $this->institution = $training->institution ?? '';
        $this->establishment_id = $training->establishment_id ?? '';
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'nullable|string|max:100',
            'domainName' => 'nullable|string|max:100',
            'levelName' => 'nullable|string|max:50',
            'series_required' => 'nullable|string|max:50',
            'institution' => 'nullable|string|max:255',
            'establishment_id' => 'nullable|exists:establishments,id',
        ]);

        $establishment = $this->establishment_id ? Establishment::find($this->establishment_id) : null;

        $payload = [
            'name' => $this->name,
            'description' => $this->description ?: null,
            'type' => $this->type ?: null,
            'domain' => $this->domainName ?: null,
            'level' => $this->levelName ?: null,
            'series_required' => $this->series_required ?: null,
            'establishment_id' => $establishment?->id,
            'institution' => $this->institution ?: $establishment?->name,
        ];

        if ($this->editingId) {
            $training = TrainingProgram::findOrFail($this->editingId);
            $training->update($payload);
            AuditLog::record('training_updated', $training);
            session()->flash('success', 'Formation mise à jour.');
        } else {
            $training = TrainingProgram::create($payload);
            AuditLog::record('training_created', $training);
            session()->flash('success', 'Formation créée.');
        }

        $this->resetForm();
    }

    public function delete($id): void
    {
        $training = TrainingProgram::findOrFail($id);
        AuditLog::record('training_deleted', $training, ['name' => $training->name]);
        $training->delete();
        session()->flash('success', 'Formation supprimée.');
    }

    public function closeForm(): void
    {
        $this->resetForm();
    }

    public function render()
    {
        $trainings = TrainingProgram::with('establishment')
            ->when($this->search, function ($query) {
                $search = '%'.$this->search.'%';
                $query->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', $search)
                        ->orWhere('institution', 'like', $search)
                        ->orWhere('description', 'like', $search);
                });
            })
            ->when($this->domain, fn ($query) => $query->where('domain', $this->domain))
            ->when($this->level, fn ($query) => $query->where('level', $this->level))
            ->orderBy('name')
            ->paginate(12);

        $domains = TrainingProgram::query()->whereNotNull('domain')->distinct()->orderBy('domain')->pluck('domain');
        $levels = TrainingProgram::query()->whereNotNull('level')->distinct()->orderBy('level')->pluck('level');
        $establishments = Establishment::orderBy('name')->get();

        return view('livewire.admin.formations-management', compact('trainings', 'domains', 'levels', 'establishments'));
    }

    private function resetForm(): void
    {
        $this->reset([
            'showForm', 'editingId', 'name', 'description', 'type', 'domainName',
            'levelName', 'series_required', 'institution', 'establishment_id',
        ]);
        $this->resetValidation();
    }
}
