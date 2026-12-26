<?php

namespace App\Livewire\Counselor;

use App\Models\AuditLog;
use App\Models\Experience;
use App\Notifications\ParentAlert;
use App\Services\GamificationService;
use App\Services\StudentInsight;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class ValidationExperiences extends Component
{
    public $filter = 'pending';

    public $selectedId = null;

    public $comment = '';

    public function openReview($id): void
    {
        $experience = $this->assignedExperience($id);
        $this->selectedId = $experience->id;
        $this->comment = $experience->counselor_comment ?? '';
    }

    public function closeReview(): void
    {
        $this->selectedId = null;
        $this->comment = '';
    }

    public function validateExperience($id = null): void
    {
        $exp = $this->assignedExperience($id ?? $this->selectedId);

        if (! Gate::allows('validate', $exp)) {
            session()->flash('error', 'Vous n\'êtes pas autorisé à valider cette expérience.');

            return;
        }

        $exp->update([
            'status' => 'validated',
            'counselor_comment' => $this->comment,
        ]);

        GamificationService::awardPoints(
            $exp->user,
            20,
            'Expérience validée par le conseiller',
            'experience_validated',
            $exp->id
        );

        AuditLog::record('experience_validated', $exp, [
            'student_id' => $exp->user_id,
        ]);

        foreach ($exp->user->parents()->wherePivot('status', 'validee')->get() as $parent) {
            $parent->notify(new ParentAlert(
                'Expérience CAP PARCOURS validée',
                $exp->user->name.' a une expérience validée : '.$exp->title,
                'experience'
            ));
        }

        $this->closeReview();
        session()->flash('success', 'Expérience validée.');
    }

    public function rejectExperience($id = null): void
    {
        $this->requestClarification($id);
    }

    public function requestClarification($id = null): void
    {
        $exp = $this->assignedExperience($id ?? $this->selectedId);

        if (! Gate::allows('validate', $exp)) {
            session()->flash('error', 'Non autorisé.');

            return;
        }

        $this->validate([
            'comment' => 'required|string|min:4|max:1000',
        ]);

        $exp->update([
            'status' => 'rejected',
            'counselor_comment' => $this->comment,
        ]);

        AuditLog::record('experience_clarification_requested', $exp, [
            'student_id' => $exp->user_id,
        ]);

        $this->closeReview();
        session()->flash('success', 'Une précision a été demandée à l\'élève.');
    }

    public function render()
    {
        $studentIds = StudentInsight::assignedStudentIds(Auth::user());

        $query = Experience::whereIn('user_id', $studentIds)
            ->with(['user', 'skills'])
            ->latest();

        if ($this->filter === 'pending') {
            $query->where('status', 'submitted');
        } elseif ($this->filter === 'validated') {
            $query->where('status', 'validated');
        }

        $experiences = $query->get();
        $selected = $this->selectedId
            ? $experiences->firstWhere('id', $this->selectedId) ?? Experience::with(['user', 'skills'])->find($this->selectedId)
            : null;

        return view('livewire.counselor.validation-experiences', compact('experiences', 'selected'));
    }

    private function assignedExperience($id): Experience
    {
        $exp = Experience::with('user')->findOrFail($id);
        abort_unless(StudentInsight::assignedStudentIds(Auth::user())->contains($exp->user_id), 403);

        return $exp;
    }
}
