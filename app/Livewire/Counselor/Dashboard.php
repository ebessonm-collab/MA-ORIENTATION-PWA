<?php

namespace App\Livewire\Counselor;

use App\Models\CounselorNote;
use App\Models\Experience;
use App\Models\OrientationSession;
use App\Models\User;
use App\Services\StudentInsight;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Dashboard extends Component
{
    public $search = '';

    public function render()
    {
        $counselor = Auth::user();
        $studentIds = StudentInsight::assignedStudentIds($counselor);

        $students = User::query()
            ->whereIn('id', $studentIds)
            ->when($this->search, function ($query) {
                $search = '%'.$this->search.'%';
                $query->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', $search)
                        ->orWhere('matricule', 'like', $search)
                        ->orWhere('email', 'like', $search);
                });
            })
            ->orderBy('name')
            ->get()
            ->map(function (User $student) {
                $latest = StudentInsight::latestResult($student);

                return [
                    'student' => $student,
                    'latest' => $latest,
                    'pending' => Experience::where('user_id', $student->id)->where('status', 'submitted')->count(),
                ];
            });

        $pendingExperiences = Experience::whereIn('user_id', $studentIds)->where('status', 'submitted')->count();
        $upcomingSessions = OrientationSession::where('counselor_id', $counselor->id)
            ->where('status', 'planned')
            ->where('scheduled_at', '>=', now())
            ->count();
        $notesCount = CounselorNote::where('counselor_id', $counselor->id)->count();

        return view('livewire.counselor.dashboard', [
            'students' => $students,
            'studentsCount' => $studentIds->count(),
            'pendingExperiences' => $pendingExperiences,
            'upcomingSessions' => $upcomingSessions,
            'notesCount' => $notesCount,
        ]);
    }
}
