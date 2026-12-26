<?php

namespace App\Livewire\Student;

use Livewire\Component;
use App\Models\AcademicResult;
use App\Models\EstablishmentProgram;
use App\Models\Career;
use Illuminate\Support\Facades\Auth;

class Recommendations extends Component
{
    public function render()
    {
        $user = Auth::user();
        $lastResult = AcademicResult::where('user_id', $user->id)
            ->orderByDesc('academic_year')
            ->orderByDesc('trimester')
            ->first();

        $average = $lastResult?->average ?? 0;
        $series = $lastResult?->series_code ?? null;

        $formations = EstablishmentProgram::with('establishment')
            ->where('min_average', '<=', $average)
            ->when($series, fn($q) => $q->where('series_required', 'like', "%$series%"))
            ->orderByDesc('min_average')
            ->take(8)
            ->get();

        $careers = Career::whereNotNull('description')->take(5)->get();

        return view('livewire.student.recommendations', compact('average', 'series', 'formations', 'careers', 'lastResult'));
    }
}
