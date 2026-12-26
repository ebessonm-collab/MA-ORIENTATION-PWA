<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use App\Models\Establishment;
use Livewire\Component;
use Livewire\WithPagination;

class EstablishmentsManagement extends Component
{
    use WithPagination;

    public $search = '';

    public $city = '';

    public $type = '';

    public $showForm = false;

    public $editingId = null;

    public $name = '';

    public $acronym = '';

    public $cityName = '';

    public $typeName = '';

    public $region = '';

    public $description = '';

    public $website = '';

    protected $paginationTheme = 'tailwind';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCity(): void
    {
        $this->resetPage();
    }

    public function updatingType(): void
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
        $establishment = Establishment::findOrFail($id);
        $this->editingId = $establishment->id;
        $this->name = $establishment->name;
        $this->acronym = $establishment->acronym ?? '';
        $this->cityName = $establishment->city ?? '';
        $this->typeName = $establishment->type ?? '';
        $this->region = $establishment->region ?? '';
        $this->description = $establishment->description ?? '';
        $this->website = $establishment->website ?? '';
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'acronym' => 'nullable|string|max:50',
            'cityName' => 'nullable|string|max:100',
            'typeName' => 'nullable|string|max:100',
            'region' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'website' => 'nullable|url|max:255',
        ]);

        $payload = [
            'name' => $this->name,
            'acronym' => $this->acronym ?: null,
            'city' => $this->cityName ?: null,
            'type' => $this->typeName ?: null,
            'region' => $this->region ?: null,
            'description' => $this->description ?: null,
            'website' => $this->website ?: null,
        ];

        if ($this->editingId) {
            $establishment = Establishment::findOrFail($this->editingId);
            $establishment->update($payload);
            AuditLog::record('establishment_updated', $establishment);
            session()->flash('success', 'Établissement mis à jour.');
        } else {
            $establishment = Establishment::create($payload);
            AuditLog::record('establishment_created', $establishment);
            session()->flash('success', 'Établissement créé.');
        }

        $this->resetForm();
    }

    public function delete($id): void
    {
        $establishment = Establishment::findOrFail($id);
        AuditLog::record('establishment_deleted', $establishment, ['name' => $establishment->name]);
        $establishment->delete();
        session()->flash('success', 'Établissement supprimé.');
    }

    public function closeForm(): void
    {
        $this->resetForm();
    }

    public function render()
    {
        $establishments = Establishment::withCount('programs')
            ->when($this->search, function ($query) {
                $search = '%'.$this->search.'%';
                $query->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', $search)
                        ->orWhere('acronym', 'like', $search)
                        ->orWhere('city', 'like', $search);
                });
            })
            ->when($this->city, fn ($query) => $query->where('city', $this->city))
            ->when($this->type, fn ($query) => $query->where('type', $this->type))
            ->orderBy('name')
            ->paginate(12);

        $cities = Establishment::query()->whereNotNull('city')->distinct()->orderBy('city')->pluck('city');
        $types = Establishment::query()->whereNotNull('type')->distinct()->orderBy('type')->pluck('type');

        return view('livewire.admin.establishments-management', compact('establishments', 'cities', 'types'));
    }

    private function resetForm(): void
    {
        $this->reset(['showForm', 'editingId', 'name', 'acronym', 'cityName', 'typeName', 'region', 'description', 'website']);
        $this->resetValidation();
    }
}
