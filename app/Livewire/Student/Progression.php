<?php

namespace App\Livewire\Student;

use Livewire\Component;
use App\Models\Badge;
use App\Models\UserPoint;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Progression extends Component
{
    public function render()
    {
        $user = Auth::user();
        $totalPoints = DB::table('user_points')->where('user_id', $user->id)->sum('points');
        $badges = Badge::all();
        $earned = $user->badges()->pluck('badge_id')->toArray();

        return view('livewire.student.progression', compact('totalPoints', 'badges', 'earned'));
    }
}
