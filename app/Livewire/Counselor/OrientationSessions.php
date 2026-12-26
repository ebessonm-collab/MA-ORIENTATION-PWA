<?php

namespace App\Livewire\Counselor;

use App\Models\AuditLog;
use App\Models\OrientationSession;
use App\Models\User;
use App\Notifications\ParentAlert;
use App\Services\StudentInsight;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class OrientationSessions extends Component
{
    public $filter = 'upcoming';

    public $showForm = false;

    public $studentId = '';

    public $scheduledAt = '';

    public $subject = 'Choix de filière post-BAC';

    public $notes = '';

    public function mount(): void
    {
        $requestedStudent = request()->integer('eleve');
        if ($requestedStudent && StudentInsight::assignedStudentIds(Auth::user())->contains($requestedStudent)) {
            $this->studentId = $requestedStudent;
            $this->showForm = true;
        }
    }

    public function openForm(): void
    {
        $this->resetValidation();
        $this->showForm = true;
    }

    public function closeForm(): void
    {
        $this->showForm = false;
        $this->reset(['studentId', 'scheduledAt', 'notes']);
        $this->subject = 'Choix de filière post-BAC';
    }

    public function save(): void
    {
        $this->validate([
            'studentId' => 'required|exists:users,id',
            'scheduledAt' => 'required|date',
            'subject' => 'required|string|max:255',
            'notes' => 'nullable|string|max:2000',
        ]);

        $student = User::findOrFail($this->studentId);
        abort_unless(StudentInsight::isAssigned(Auth::user(), $student), 403);

        $session = OrientationSession::create([
            'counselor_id' => Auth::id(),
            'student_id' => $student->id,
            'scheduled_at' => $this->scheduledAt,
            'subject' => $this->subject,
            'notes' => $this->notes,
            'status' => 'planned',
        ]);

        AuditLog::record('orientation_session_planned', $session, [
            'student_id' => $student->id,
        ]);

        foreach ($student->parents()->wherePivot('status', 'validee')->get() as $parent) {
            $parent->notify(new ParentAlert(
                'Séance d\'orientation planifiée',
                'Une séance « '.$session->subject.' » a été planifiée pour '.$student->name.'.',
                'session'
            ));
        }

        $this->closeForm();
        session()->flash('success', 'Séance d\'orientation planifiée.');
    }

    public function markCompleted($id): void
    {
        $session = $this->ownedSession($id);
        $session->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);
        AuditLog::record('orientation_session_completed', $session);
        session()->flash('success', 'Séance marquée comme terminée.');
    }

    public function cancel($id): void
    {
        $session = $this->ownedSession($id);
        $session->update(['status' => 'cancelled']);
        AuditLog::record('orientation_session_cancelled', $session);
        session()->flash('success', 'Séance annulée.');
    }

    public function render()
    {
        $query = OrientationSession::with('student')
            ->where('counselor_id', Auth::id())
            ->orderByDesc('scheduled_at');

        if ($this->filter === 'upcoming') {
            $query->where('status', 'planned');
        } elseif ($this->filter === 'completed') {
            $query->where('status', 'completed');
        } elseif ($this->filter === 'cancelled') {
            $query->where('status', 'cancelled');
        }

        $sessions = $query->get();
        $students = User::whereIn('id', StudentInsight::assignedStudentIds(Auth::user()))->orderBy('name')->get();
        $subjects = [
            'Choix de filière post-BAC',
            'Suivi progression scolaire',
            'Projet professionnel',
            'Préparation des concours',
            'Bilan CAP PARCOURS',
        ];

        return view('livewire.counselor.orientation-sessions', compact('sessions', 'students', 'subjects'));
    }

    private function ownedSession($id): OrientationSession
    {
        return OrientationSession::where('counselor_id', Auth::id())->findOrFail($id);
    }
}
