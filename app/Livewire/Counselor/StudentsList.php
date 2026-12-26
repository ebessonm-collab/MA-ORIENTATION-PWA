<?php

namespace App\Livewire\Counselor;

use App\Models\Experience;
use App\Models\User;
use App\Services\StudentInsight;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class StudentsList extends Component
{
    public $search = '';

    public function render()
    {
        $studentIds = StudentInsight::assignedStudentIds(Auth::user());

        $students = User::query()
            ->whereIn('id', $studentIds)
            ->when($this->search, function ($query) {
                $search = '%'.$this->search.'%';
                $query->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', $search)
                        ->orWhere('matricule', 'like', $search)
                        ->orWhere('school_name', 'like', $search);
                });
            })
            ->orderBy('name')
            ->get()
            ->map(function (User $student) {
                return [
                    'student' => $student,
                    'latest' => StudentInsight::latestResult($student),
                    'pending' => Experience::where('user_id', $student->id)->where('status', 'submitted')->count(),
                    'validated' => Experience::where('user_id', $student->id)->where('status', 'validated')->count(),
                ];
            });

        return view('livewire.counselor.students-list', compact('students'));
    }
}
