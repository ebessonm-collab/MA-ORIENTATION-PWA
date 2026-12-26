<?php

namespace App\Livewire\Student;

use App\Models\AcademicResult;
use App\Models\Career;
use App\Models\Establishment;
use App\Models\EstablishmentProgram;
use App\Models\QuizAttempt;
use App\Models\TrainingProgram;
use App\Support\CatalogLook;
use Illuminate\Support\Collection;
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

    public $tab = 'toutes';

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

    public function setTab(string $tab): void
    {
        $this->tab = in_array($tab, ['toutes', 'formations', 'metiers'], true) ? $tab : 'toutes';
    }

    public function resetFormationFilters(): void
    {
        $this->reset(['search', 'domain', 'city', 'level']);
        $this->resetPage('formationsPage');
    }

    public function resetCareerFilters(): void
    {
        $this->reset(['careerSearch', 'careerDomain']);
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

        $skillNames = $user->experiences()
            ->with('skills')
            ->get()
            ->flatMap(fn ($experience) => $experience->skills->pluck('name'))
            ->unique()
            ->values();

        $experienceTitles = $user->experiences()->pluck('title');
        $quizSubjects = QuizAttempt::query()
            ->with('quiz')
            ->where('user_id', $user->id)
            ->get()
            ->pluck('quiz.subject')
            ->filter()
            ->unique()
            ->values();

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

        $formations->setCollection(
            $formations->getCollection()->map(function ($program) use ($average, $series, $skillNames, $experienceTitles, $quizSubjects) {
                $match = $this->scoreFormation($program, (float) $average, $series, $skillNames, $experienceTitles, $quizSubjects);
                $program->match_score = $match['score'];
                $program->match_reasons = $match['reasons'];

                return $program;
            })
        );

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

        $careers->setCollection(
            $careers->getCollection()->map(function ($career) use ($series, $skillNames, $experienceTitles, $quizSubjects) {
                $match = $this->scoreCareer($career, $series, $skillNames, $experienceTitles, $quizSubjects);
                $career->match_score = $match['score'];
                $career->match_reasons = $match['reasons'];

                return $career;
            })
        );

        $spotlightPool = EstablishmentProgram::with('establishment');
        if ($lastResult) {
            $spotlightPool->where(function ($query) use ($average) {
                $query->whereNull('min_average')->orWhere('min_average', '<=', $average);
            })->compatibleWithSeries($series);
        }

        $featuredFormation = $spotlightPool
            ->orderByDesc('min_average')
            ->take(24)
            ->get()
            ->map(function ($program) use ($average, $series, $skillNames, $experienceTitles, $quizSubjects) {
                $match = $this->scoreFormation($program, (float) $average, $series, $skillNames, $experienceTitles, $quizSubjects);
                $program->match_score = $match['score'];
                $program->match_reasons = $match['reasons'];

                return $program;
            })
            ->sortByDesc('match_score')
            ->first();

        $featuredCareer = Career::query()
            ->whereNotNull('description')
            ->get()
            ->map(function ($career) use ($series, $skillNames, $experienceTitles, $quizSubjects) {
                $match = $this->scoreCareer($career, $series, $skillNames, $experienceTitles, $quizSubjects);
                $career->match_score = $match['score'];
                $career->match_reasons = $match['reasons'];

                return $career;
            })
            ->sortByDesc('match_score')
            ->first();

        $featured = $featuredFormation;
        $featuredKind = 'formation';
        if ($featuredCareer && (! $featuredFormation || $featuredCareer->match_score > $featuredFormation->match_score)) {
            $featured = $featuredCareer;
            $featuredKind = 'career';
        }

        $domains = EstablishmentProgram::query()->whereNotNull('domain')->distinct()->orderBy('domain')->pluck('domain');
        $levels = EstablishmentProgram::query()->whereNotNull('level')->distinct()->orderBy('level')->pluck('level');
        $cities = Establishment::query()->distinct()->orderBy('city')->pluck('city')->filter();
        $careerDomains = Career::query()->whereNotNull('domain')->distinct()->orderBy('domain')->pluck('domain');
        $trainingCount = TrainingProgram::count();
        $recommendationCount = $formations->total() + $careers->total();
        $topScore = (int) ($featured->match_score ?? 0);
        $formationFilterCount = collect([$this->search, $this->domain, $this->city, $this->level])->filter()->count();
        $careerFilterCount = collect([$this->careerSearch, $this->careerDomain])->filter()->count();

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
            'trainingCount',
            'featured',
            'featuredKind',
            'recommendationCount',
            'topScore',
            'skillNames',
            'formationFilterCount',
            'careerFilterCount'
        ));
    }

    private function scoreFormation(
        EstablishmentProgram $program,
        float $average,
        ?string $series,
        Collection $skillNames,
        Collection $experienceTitles,
        Collection $quizSubjects
    ): array {
        $score = 52;
        $reasons = [];
        $requiredSeries = CatalogLook::seriesList($program->series_required);

        if ($series && ($requiredSeries === [] || in_array($series, $requiredSeries, true))) {
            $score += 18;
            $reasons[] = 'Compatible avec ta série '.$series;
        } elseif ($series) {
            $reasons[] = 'Série à vérifier auprès de l’établissement';
        }

        if ($program->min_average !== null && $average > 0) {
            $margin = $average - (float) $program->min_average;
            if ($margin >= 0) {
                $score += min(16, 8 + (int) round($margin * 2));
                $reasons[] = 'Ta moyenne de '.$average.'/20 atteint le seuil indicatif de '.$program->min_average;
            }
        } elseif ($average > 0) {
            $score += 6;
            $reasons[] = 'Aucun seuil de moyenne n’est renseigné pour cette filière';
        }

        $domain = (string) $program->domain;
        if ($this->profileTouchesDomain($domain, $skillNames, $experienceTitles, $quizSubjects)) {
            $score += 10;
            $reasons[] = 'Ton CAP PARCOURS et tes centres d’intérêt rejoignent le domaine '.$domain;
        }

        if ($skillNames->isNotEmpty()) {
            $score += 4;
            $reasons[] = 'Compétences CAP PARCOURS : '.$skillNames->take(3)->implode(', ');
        }

        if ($quizSubjects->isNotEmpty()) {
            $score += 3;
            $reasons[] = 'Quiz réalisés : '.$quizSubjects->take(2)->implode(', ');
        }

        return [
            'score' => max(48, min(98, $score)),
            'reasons' => array_slice($reasons, 0, 4),
        ];
    }

    private function scoreCareer(
        Career $career,
        ?string $series,
        Collection $skillNames,
        Collection $experienceTitles,
        Collection $quizSubjects
    ): array {
        $score = 50;
        $reasons = [];
        $recommended = CatalogLook::seriesList($career->series_recommended);

        if ($series && ($recommended === [] || in_array($series, $recommended, true))) {
            $score += 18;
            $reasons[] = 'Série '.$series.' conseillée pour ce métier';
        }

        $careerSkills = mb_strtolower((string) $career->skills);
        $overlap = $skillNames->filter(fn ($skill) => str_contains($careerSkills, mb_strtolower($skill)));
        if ($overlap->isNotEmpty()) {
            $score += 12;
            $reasons[] = 'Compétences déjà mobilisées : '.$overlap->take(3)->implode(', ');
        } elseif ($skillNames->isNotEmpty()) {
            $score += 4;
            $reasons[] = 'Ton CAP PARCOURS peut nourrir ce projet métier';
        }

        if ($this->profileTouchesDomain((string) $career->domain, $skillNames, $experienceTitles, $quizSubjects)) {
            $score += 10;
            $reasons[] = 'Tes expériences et quiz se rapprochent du domaine '.$career->domain;
        }

        if ($career->outlook) {
            $score += 4;
            $reasons[] = 'Perspectives en Côte d’Ivoire à explorer';
        }

        return [
            'score' => max(46, min(97, $score)),
            'reasons' => array_slice($reasons, 0, 4),
        ];
    }

    private function profileTouchesDomain(
        string $domain,
        Collection $skillNames,
        Collection $experienceTitles,
        Collection $quizSubjects
    ): bool {
        $profile = mb_strtolower($skillNames->implode(' ').' '.$experienceTitles->implode(' ').' '.$quizSubjects->implode(' '));

        $needles = match ($domain) {
            'Santé' => ['svt', 'laboratoire', 'santé', 'biomédical'],
            'Agronomie' => ['svt', 'biodiversité', 'agri'],
            'Informatique', 'Statistique' => ['math', 'numérique', 'informatique', 'problème'],
            'Communication', 'Arts' => ['communication', 'oral'],
            'Éducation' => ['communication', 'projet tutoré'],
            default => ['organisation', 'autonomie'],
        };

        foreach ($needles as $needle) {
            if (str_contains($profile, $needle)) {
                return true;
            }
        }

        return false;
    }
}
