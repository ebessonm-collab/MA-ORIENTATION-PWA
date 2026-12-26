<?php

namespace App\Livewire\Student;

use Livewire\Component;
use App\Models\AcademicResult;
use App\Models\Experience;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    public function render()
    {
        $user = Auth::user();
        $results = AcademicResult::where('user_id', $user->id)
            ->orderBy('academic_year', 'desc')
            ->orderBy('trimester', 'desc')
            ->take(5)
            ->get();

        $experiences = Experience::where('user_id', $user->id)
            ->latest()
            ->take(3)
            ->get();

        return view('livewire.student.dashboard', compact('results', 'experiences'));
    }
}
