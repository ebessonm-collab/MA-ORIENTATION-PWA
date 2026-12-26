<?php

namespace App\Livewire\Student;

use Livewire\Component;
use App\Models\Series;
use App\Models\AcademicResult;
use Illuminate\Support\Facades\Auth;

class AddAcademicResults extends Component
{
    public $level = '';
    public $seriesCode = '';
    public $trimester = 1;
    public $academicYear = '';
    public $grades = [];
    public $availableSubjects = [];
    public $average = null;
    public $seriesOptions = [];

    public $levels = [
        '3eme' => 'Troisième',
        '2nde' => 'Seconde',
        '1ere' => 'Première',
        'terminale' => 'Terminale',
    ];

    public function mount()
    {
        $currentYear = now()->year;
        $this->academicYear = $currentYear . '-' . ($currentYear + 1);
    }

    public function updatedLevel($value)
    {
        $this->seriesCode = '';
        $this->availableSubjects = [];
        $this->grades = [];
        $this->average = null;

        $this->seriesOptions = match($value) {
            '3eme' => Series::where('code', '3eme')->get(),
            '2nde' => Series::whereIn('code', ['2A', '2C'])->get(),
            '1ere', 'terminale' => Series::whereIn('code', ['A1', 'A2', 'C', 'D'])->get(),
            default => collect(),
        };
    }

    public function updatedSeriesCode($value)
    {
        $this->loadSubjects();
    }

    public function loadSubjects()
    {
        $this->grades = [];
        $this->average = null;
        $this->availableSubjects = [];

        if (!$this->level || !$this->seriesCode) {
            return;
        }

        $series = Series::where('code', $this->seriesCode)->first();

        if (!$series) {
            session()->flash('warning', 'Série non reconnue.');
            return;
        }

        $coefficients = $series->coefficients()
            ->where('level', $this->level)
            ->with('subject')
            ->get();

        if ($coefficients->isEmpty()) {
            session()->flash('warning', 'Les coefficients correspondant à cette classe, cette série et cette année scolaire ne sont pas encore disponibles. La saisie des résultats avec calcul officiel est temporairement indisponible.');
            return;
        }

        $this->availableSubjects = $coefficients->map(function ($item) {
            return [
                'coefficient_id' => $item->id,
                'subject_id'     => $item->subject_id,
                'name'           => $item->subject->name,
                'coefficient'    => $item->coefficient,
                'is_optional'    => $item->is_optional ?? false,
            ];
        })->toArray();
    }

    public function updatedGrades()
    {
        $this->calculateAverage();
    }

    public function calculateAverage()
    {
        $totalPoints = 0;
        $totalCoefficients = 0;

        foreach ($this->availableSubjects as $subject) {
            $note = $this->grades[$subject['subject_id']] ?? null;

            if ($note !== null && $note !== '' && is_numeric($note)) {
                $note = floatval($note);

                if ($note < 0 || $note > 20) continue;

                $totalPoints += $note * $subject['coefficient'];
                $totalCoefficients += $subject['coefficient'];
            }
        }

        $this->average = $totalCoefficients > 0
            ? round($totalPoints / $totalCoefficients, 2)
            : null;
    }

    public function save()
    {
        $this->validate([
            'level' => 'required',
            'seriesCode' => 'required',
            'trimester' => 'required|in:1,2,3',
            'academicYear' => 'required',
            'grades' => 'required|array',
        ]);

        $this->calculateAverage();

        $result = AcademicResult::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'academic_year' => $this->academicYear,
                'level' => $this->level,
                'series_code' => $this->seriesCode,
                'trimester' => $this->trimester,
            ],
            [
                'average' => $this->average,
                'total_coefficients' => collect($this->availableSubjects)->sum('coefficient'),
                'status' => 'submitted',
            ]
        );

        $result->items()->delete();

        foreach ($this->availableSubjects as $subject) {
            $note = $this->grades[$subject['subject_id']] ?? null;

            if ($note !== null && $note !== '' && is_numeric($note)) {
                $note = floatval($note);

                $result->items()->create([
                    'subject_id'  => $subject['subject_id'],
                    'coefficient' => $subject['coefficient'],
                    'grade'       => $note,
                    'points'      => $note * $subject['coefficient'],
                ]);
            }
        }

        foreach (Auth::user()->parents()->wherePivot('status', 'validee')->get() as $parent) {
            $parent->notify(new \App\Notifications\ParentAlert(
                'Nouveau bulletin disponible',
                Auth::user()->name.' a enregistré un bulletin (trimestre '.$this->trimester.').',
                'info'
            ));
        }

        session()->flash('success', 'Résultats enregistrés avec succès ! Moyenne : ' . ($this->average ?? '—') . '/20');
    }

    public function render()
    {
        return view('livewire.student.add-academic-results');
    }
}
