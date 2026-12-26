<?php

namespace App\Livewire\Student;

use App\Models\AcademicResult;
use App\Models\Career;
use App\Models\Establishment;
use App\Models\EstablishmentProgram;
use App\Models\TrainingProgram;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Recommendations extends Component
{
    use WithPagination;

    public $search = '';
    public $domain = '';
    public $city = '';
    public $level = '';
    public $careerDomain = '';
    public $careerSearch = '';

    protected $paginationTheme = 'tailwind';

    public function updatingSearch(): void
    {
        $this->resetPage('formationsPage');
    }

    public function updatingDomain(): void
    {
        $this->resetPage('formationsPage');
    }

    public function updatingCity(): void
    {
        $this->resetPage('formationsPage');
    }

    public function updatingLevel(): void
    {
        $this->resetPage('formationsPage');
    }

    public function updatingCareerSearch(): void
    {
        $this->resetPage('careersPage');
    }

    public function updatingCareerDomain(): void
    {
        $this->resetPage('careersPage');
    }

    public function render()
    {
        $user = Auth::user();
        $lastResult = AcademicResult::where('user_id', $user->id)
            ->orderByDesc('academic_year')
            ->orderByDesc('trimester')
            ->first();

        $average = $lastResult?->average ?? 0;
        $series = $lastResult?->series_code ?? null;

        $formationsQuery = EstablishmentProgram::with('establishment');

        if ($lastResult) {
            $formationsQuery->where(function ($query) use ($average) {
                $query->whereNull('min_average')->orWhere('min_average', '<=', $average);
            })->compatibleWithSeries($series);
        }

        if ($this->search) {
            $search = '%'.$this->search.'%';
            $formationsQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', $search)
                    ->orWhere('description', 'like', $search)
                    ->orWhere('domain', 'like', $search)
                    ->orWhereHas('establishment', function ($establishment) use ($search) {
                        $establishment->where('name', 'like', $search)
                            ->orWhere('acronym', 'like', $search)
                            ->orWhere('city', 'like', $search);
                    });
            });
        }

        if ($this->domain) {
            $formationsQuery->where('domain', $this->domain);
        }

        if ($this->level) {
            $formationsQuery->where('level', $this->level);
        }

        if ($this->city) {
            $formationsQuery->whereHas('establishment', fn ($establishment) => $establishment->where('city', $this->city));
        }

        $formations = $formationsQuery
            ->orderByDesc('min_average')
            ->paginate(8, ['*'], 'formationsPage');

        $careersQuery = Career::query()->whereNotNull('description');

        if ($this->careerSearch) {
            $search = '%'.$this->careerSearch.'%';
            $careersQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', $search)
                    ->orWhere('description', 'like', $search)
                    ->orWhere('skills', 'like', $search)
                    ->orWhere('outlook', 'like', $search)
                    ->orWhere('domain', 'like', $search);
            });
        }

        if ($this->careerDomain) {
            $careersQuery->where('domain', $this->careerDomain);
        }

        $careers = $careersQuery->orderBy('name')->paginate(8, ['*'], 'careersPage');

        $domains = EstablishmentProgram::query()->whereNotNull('domain')->distinct()->orderBy('domain')->pluck('domain');
        $levels = EstablishmentProgram::query()->whereNotNull('level')->distinct()->orderBy('level')->pluck('level');
        $cities = Establishment::query()->distinct()->orderBy('city')->pluck('city')->filter();
        $careerDomains = Career::query()->whereNotNull('domain')->distinct()->orderBy('domain')->pluck('domain');
        $trainingCount = TrainingProgram::count();

        return view('livewire.student.recommendations', compact(
            'average',
            'series',
            'formations',
            'careers',
            'lastResult',
            'domains',
            'levels',
            'cities',
            'careerDomains',
            'trainingCount'
        ));
    }
}
