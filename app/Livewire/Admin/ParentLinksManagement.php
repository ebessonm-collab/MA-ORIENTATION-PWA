<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;

class ParentLinksManagement extends Component
{
    public $comment = '';

    public function validateLink($parentId, $studentId)
    {
        DB::table('parent_student_links')
            ->where('parent_id', $parentId)
            ->where('student_id', $studentId)
            ->update([
                'status' => 'validee',
                'validated_at' => now(),
                'validated_by' => auth()->id(),
                'updated_at' => now(),
            ]);

        AuditLog::record('parent_link_validated', null, [
            'parent_id' => $parentId,
            'student_id' => $studentId,
        ]);

        session()->flash('success', 'Liaison validée.');
    }

    public function rejectLink($parentId, $studentId)
    {
        DB::table('parent_student_links')
            ->where('parent_id', $parentId)
            ->where('student_id', $studentId)
            ->update([
                'status' => 'refusee',
                'rejection_reason' => $this->comment,
                'updated_at' => now(),
            ]);

        AuditLog::record('parent_link_rejected', null, [
            'parent_id' => $parentId,
            'student_id' => $studentId,
            'reason' => $this->comment,
        ]);

        $this->comment = '';
        session()->flash('success', 'Liaison refusée.');
    }

    public function render()
    {
        $links = DB::table('parent_student_links')
            ->join('users as parents', 'parent_student_links.parent_id', '=', 'parents.id')
            ->join('users as students', 'parent_student_links.student_id', '=', 'students.id')
            ->select(
                'parent_student_links.*',
                'parents.name as parent_name',
                'parents.email as parent_email',
                'students.name as student_name',
                'students.matricule as student_matricule'
            )
            ->orderBy('parent_student_links.created_at', 'desc')
            ->get();

        return view('livewire.admin.parent-links-management', compact('links'));
    }
}
