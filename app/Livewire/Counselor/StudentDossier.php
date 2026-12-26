<?php

namespace App\Livewire\Counselor;

use App\Models\AuditLog;
use App\Models\CounselorNote;
use App\Models\User;
use App\Notifications\ParentAlert;
use App\Services\StudentInsight;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class StudentDossier extends Component
{
    public User $student;

    public $noteBody = '';

    public $visibleToParent = true;

    public function mount(User $student): void
    {
        abort_unless($student->hasRole('eleve'), 404);
        abort_unless(StudentInsight::isAssigned(Auth::user(), $student), 403);
        $this->student = $student;
    }

    public function saveNote(): void
    {
        $this->validate([
            'noteBody' => 'required|string|min:8|max:2000',
        ]);

        $note = CounselorNote::create([
            'counselor_id' => Auth::id(),
            'student_id' => $this->student->id,
            'body' => $this->noteBody,
            'visible_to_parent' => (bool) $this->visibleToParent,
        ]);

        AuditLog::record('counselor_note_created', $note, [
            'student_id' => $this->student->id,
            'visible_to_parent' => $note->visible_to_parent,
        ]);

        if ($note->visible_to_parent) {
            foreach ($this->student->parents()->wherePivot('status', 'validee')->get() as $parent) {
                $parent->notify(new ParentAlert(
                    'Nouveau conseil du conseiller',
                    Auth::user()->name.' a partagé un conseil concernant '.$this->student->name.'.',
                    'counselor_note'
                ));
            }
        }

        $this->reset(['noteBody']);
        $this->visibleToParent = true;
        session()->flash('success', 'Conseil enregistré sur le dossier de l\'élève.');
    }

    public function render()
    {
        $insight = StudentInsight::dashboard($this->student);

        return view('livewire.counselor.student-dossier', $insight);
    }
}
