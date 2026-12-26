<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;

class CounselorAssignments extends Component
{
    public $counselorId = '';
    public $studentId = '';
    public $search = '';
    public $statusFilter = '';

    public function assign()
    {
        $this->validate([
            'counselorId' => 'required|exists:users,id',
            'studentId' => 'required|exists:users,id',
        ]);

        DB::table('counselor_assignments')->updateOrInsert(
            ['counselor_id' => $this->counselorId, 'student_id' => $this->studentId],
            [
                'status' => 'active',
                'start_date' => now()->toDateString(),
                'assigned_by' => auth()->id(),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        AuditLog::record('counselor_assigned', null, [
            'counselor_id' => $this->counselorId,
            'student_id' => $this->studentId,
        ]);

        $this->reset(['counselorId', 'studentId']);
        session()->flash('success', 'Affectation créée.');
    }

    public function endAssignment($counselorId, $studentId)
    {
        DB::table('counselor_assignments')
            ->where('counselor_id', $counselorId)
            ->where('student_id', $studentId)
            ->update(['status' => 'ended', 'end_date' => now()->toDateString(), 'updated_at' => now()]);

        AuditLog::record('counselor_assignment_ended', null, [
            'counselor_id' => $counselorId,
            'student_id' => $studentId,
        ]);

        session()->flash('success', 'Affectation terminée.');
    }

    public function render()
    {
        $counselors = User::role('conseiller')->get();
        $students = User::role('eleve')->get();

        $assignments = DB::table('counselor_assignments')
            ->join('users as c', 'counselor_assignments.counselor_id', '=', 'c.id')
            ->join('users as s', 'counselor_assignments.student_id', '=', 's.id')
            ->select('counselor_assignments.*', 'c.name as counselor_name', 's.name as student_name', 's.matricule')
            ->when($this->search, function ($query) {
                $search = '%'.$this->search.'%';
                $query->where(function ($inner) use ($search) {
                    $inner->where('c.name', 'like', $search)
                        ->orWhere('s.name', 'like', $search)
                        ->orWhere('s.matricule', 'like', $search);
                });
            })
            ->when($this->statusFilter, fn ($query) => $query->where('counselor_assignments.status', $this->statusFilter))
            ->orderBy('counselor_assignments.created_at', 'desc')
            ->get();

        return view('livewire.admin.counselor-assignments', compact('counselors', 'students', 'assignments'));
    }
}
