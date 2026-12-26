<?php

namespace App\Livewire\Student;

use Livewire\Component;
use App\Models\AcademicResult;
use App\Models\Career;
use App\Models\Establishment;
use App\Models\EstablishmentProgram;
use App\Models\Experience;
use App\Models\Resource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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

        $latestResult = $results->first();
        $previousResult = $results->skip(1)->first();
        $totalPoints = (int) DB::table('user_points')->where('user_id', $user->id)->sum('points');
        $badgeCount = $user->badges()->count();
        $experienceCount = Experience::where('user_id', $user->id)->count();
        $validatedExperiences = Experience::where('user_id', $user->id)->where('status', 'validated')->count();
        $skillsCount = DB::table('experience_skill')
            ->join('experiences', 'experience_skill.experience_id', '=', 'experiences.id')
            ->where('experiences.user_id', $user->id)
            ->distinct('experience_skill.skill_id')
            ->count('experience_skill.skill_id');

        $evolution = null;
        if ($latestResult?->average !== null && $previousResult?->average !== null) {
            $evolution = round((float) $latestResult->average - (float) $previousResult->average, 2);
        }

        $establishmentCount = Establishment::count();
        $programCount = EstablishmentProgram::count();
        $careerCount = Career::count();
        $opportunityCount = Resource::where('is_published', true)->count();

        return view('livewire.student.dashboard', compact(
            'results',
            'experiences',
            'latestResult',
            'totalPoints',
            'badgeCount',
            'experienceCount',
            'validatedExperiences',
            'skillsCount',
            'evolution',
            'establishmentCount',
            'programCount',
            'careerCount',
            'opportunityCount'
        ));
    }
}
