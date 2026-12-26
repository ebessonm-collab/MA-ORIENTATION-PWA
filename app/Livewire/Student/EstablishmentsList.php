<?php

namespace App\Livewire\Student;

use App\Models\Establishment;
use App\Models\EstablishmentProgram;
use Livewire\Component;
use Livewire\WithPagination;

class EstablishmentsList extends Component
{
    use WithPagination;

    public $search = '';
    public $city = '';
    public $type = '';
    public $domain = '';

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

    public function updatingDomain(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Establishment::query()->with(['programs' => function ($programs) {
            if ($this->domain) {
                $programs->where('domain', $this->domain);
            }
            $programs->orderBy('name');
        }]);

        if ($this->search) {
            $search = '%'.$this->search.'%';
            $query->where(function ($inner) use ($search) {
                $inner->where('name', 'like', $search)
                    ->orWhere('acronym', 'like', $search)
                    ->orWhere('city', 'like', $search)
                    ->orWhere('description', 'like', $search)
                    ->orWhereHas('programs', function ($programs) use ($search) {
                        $programs->where('name', 'like', $search)
                            ->orWhere('description', 'like', $search)
                            ->orWhere('domain', 'like', $search);
                    });
            });
        }

        if ($this->city) {
            $query->where('city', $this->city);
        }

        if ($this->type) {
            $query->where('type', $this->type);
        }

        if ($this->domain) {
            $query->whereHas('programs', fn ($programs) => $programs->where('domain', $this->domain));
        }

        $establishments = $query
            ->orderByRaw("CASE type
                WHEN 'Université publique' THEN 1
                WHEN 'Grande école publique' THEN 2
                WHEN 'Université privée' THEN 3
                WHEN 'Grande école privée' THEN 4
                ELSE 5 END")
            ->orderBy('name')
            ->paginate(8);
        $cities = Establishment::query()->distinct()->orderBy('city')->pluck('city')->filter();
        $types = Establishment::query()->distinct()->orderBy('type')->pluck('type')->filter();
        $domains = EstablishmentProgram::query()->whereNotNull('domain')->distinct()->orderBy('domain')->pluck('domain');

        return view('livewire.student.establishments-list', compact('establishments', 'cities', 'types', 'domains'));
    }
}
