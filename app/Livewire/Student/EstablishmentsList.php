<?php

namespace App\Livewire\Student;

use App\Models\Career;
use App\Models\Establishment;
use App\Models\EstablishmentProgram;
use App\Models\TrainingProgram;
use Livewire\Component;
use Livewire\WithPagination;

class EstablishmentsList extends Component
{
    use WithPagination;

    public $search = '';

    public $city = '';

    public $type = '';

    public $domain = '';

    public $level = '';

    public $tab = 'etablissements';

    protected $paginationTheme = 'tailwind';

    public function updatingSearch(): void
    {
        $this->resetCatalogPages();
    }

    public function updatingCity(): void
    {
        $this->resetCatalogPages();
    }

    public function updatingType(): void
    {
        $this->resetCatalogPages();
    }

    public function updatingDomain(): void
    {
        $this->resetCatalogPages();
    }

    public function updatingLevel(): void
    {
        $this->resetCatalogPages();
    }

    public function setTab(string $tab): void
    {
        $this->tab = in_array($tab, ['formations', 'etablissements', 'metiers'], true) ? $tab : 'etablissements';
        $this->resetCatalogPages();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'city', 'type', 'domain', 'level']);
        $this->resetCatalogPages();
    }

    public function render()
    {
        $query = Establishment::query()->with(['programs' => function ($programs) {
            if ($this->domain) {
                $programs->where('domain', $this->domain);
            }
            if ($this->level) {
                $this->applyDegreeFilter($programs, 'establishment_programs');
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

        if ($this->level) {
            $query->whereHas('programs', function ($programs) {
                $this->applyDegreeFilter($programs, 'establishment_programs');
            });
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

        $trainingsQuery = TrainingProgram::query()->with('establishment');

        if ($this->search) {
            $search = '%'.$this->search.'%';
            $trainingsQuery->where(function ($inner) use ($search) {
                $inner->where('name', 'like', $search)
                    ->orWhere('description', 'like', $search)
                    ->orWhere('domain', 'like', $search)
                    ->orWhere('institution', 'like', $search)
                    ->orWhere('type', 'like', $search)
                    ->orWhereHas('establishment', function ($establishment) use ($search) {
                        $establishment->where('name', 'like', $search)
                            ->orWhere('acronym', 'like', $search)
                            ->orWhere('city', 'like', $search);
                    });
            });
        }

        if ($this->domain) {
            $trainingsQuery->where('domain', $this->domain);
        }

        if ($this->level) {
            $this->applyDegreeFilter($trainingsQuery, 'training_programs');
        }

        if ($this->city) {
            $trainingsQuery->whereHas('establishment', fn ($establishment) => $establishment->where('city', $this->city));
        }

        if ($this->type) {
            $trainingsQuery->whereHas('establishment', fn ($establishment) => $establishment->where('type', $this->type));
        }

        $trainings = $trainingsQuery->orderBy('name')->paginate(9, ['*'], 'trainingsPage');

        $careersQuery = Career::query()->whereNotNull('description');

        if ($this->search) {
            $search = '%'.$this->search.'%';
            $careersQuery->where(function ($inner) use ($search) {
                $inner->where('name', 'like', $search)
                    ->orWhere('description', 'like', $search)
                    ->orWhere('skills', 'like', $search)
                    ->orWhere('outlook', 'like', $search)
                    ->orWhere('domain', 'like', $search);
            });
        }

        if ($this->domain) {
            $careersQuery->where('domain', $this->domain);
        }

        $careers = $careersQuery->orderBy('name')->paginate(9, ['*'], 'careersPage');

        $cities = Establishment::query()->distinct()->orderBy('city')->pluck('city')->filter();
        $types = Establishment::query()->distinct()->orderBy('type')->pluck('type')->filter();
        $domains = EstablishmentProgram::query()->whereNotNull('domain')->distinct()->orderBy('domain')->pluck('domain');
        $establishmentCount = Establishment::count();
        $trainingCount = TrainingProgram::count();
        $programCount = EstablishmentProgram::count();
        $careerCount = Career::count();
        $activeFilterCount = collect([$this->search, $this->city, $this->type, $this->domain, $this->level])->filter()->count();
        $resultCount = match ($this->tab) {
            'formations' => $trainings->total(),
            'metiers' => $careers->total(),
            default => $establishments->total(),
        };

        return view('livewire.student.establishments-list', compact(
            'establishments',
            'trainings',
            'careers',
            'cities',
            'types',
            'domains',
            'establishmentCount',
            'trainingCount',
            'programCount',
            'careerCount',
            'activeFilterCount',
            'resultCount'
        ));
    }

    private function resetCatalogPages(): void
    {
        $this->resetPage();
        $this->resetPage('trainingsPage');
        $this->resetPage('careersPage');
    }

    private function applyDegreeFilter($query, string $source): void
    {
        $degree = $this->level;

        $query->where(function ($inner) use ($degree, $source) {
            match ($degree) {
                'BTS' => $inner->where('level', 'like', '%Bac+2%')
                    ->orWhere('name', 'like', '%BTS%')
                    ->when($source === 'training_programs', fn ($q) => $q->orWhere('type', 'BTS')),
                'Licence' => $inner->where('level', 'like', '%Bac+3%')
                    ->orWhere('name', 'like', '%Licence%')
                    ->when($source === 'training_programs', fn ($q) => $q->orWhere('type', 'Licence')),
                'Master' => $inner->where('level', 'like', '%Bac+5%')
                    ->orWhere('name', 'like', '%Master%')
                    ->when($source === 'training_programs', fn ($q) => $q->orWhere('type', 'Master')),
                'Ingénieur' => $inner->where('name', 'like', '%Ingénieur%')
                    ->orWhere('name', 'like', '%Ingenieur%')
                    ->when($source === 'training_programs', fn ($q) => $q->orWhere('type', 'like', '%Ingénieur%')),
                'Doctorat' => $inner->where('name', 'like', '%Doctorat%')
                    ->orWhere('level', 'like', '%Bac+6%')
                    ->orWhere('level', 'like', '%Bac+7%'),
                default => $inner->where('level', $degree)->orWhere('name', 'like', '%'.$degree.'%'),
            };
        });
    }
}
