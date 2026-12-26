<?php

namespace App\Livewire\Counselor;

use Livewire\Component;
use App\Models\Experience;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ValidationExperiences extends Component
{
    public $comment = '';

    public function validateExperience($id)
    {
        $exp = Experience::findOrFail($id);

        if (!Gate::allows('validate', $exp)) {
            session()->flash('error', 'Vous n\'êtes pas autorisé à valider cette expérience.');
            return;
        }

        $exp->update([
            'status' => 'validated',
            'counselor_comment' => $this->comment,
        ]);

        // Points idempotents à la validation
        \App\Services\GamificationService::awardPoints(
            $exp->user,
            20,
            'Expérience validée par le conseiller',
            'experience_validated',
            $exp->id
        );

        $this->comment = '';
        session()->flash('success', 'Expérience validée.');
    }

    public function rejectExperience($id)
    {
        $exp = Experience::findOrFail($id);

        if (!Gate::allows('validate', $exp)) {
            session()->flash('error', 'Non autorisé.');
            return;
        }

        $exp->update([
            'status' => 'rejected',
            'counselor_comment' => $this->comment,
        ]);

        $this->comment = '';
        session()->flash('success', 'Expérience rejetée.');
    }

    public function render()
    {
        $counselorId = Auth::id();

        $pending = Experience::where('status', 'submitted')
            ->whereHas('user', function ($q) use ($counselorId) {
                $q->whereIn('id', function ($sub) use ($counselorId) {
                    $sub->select('student_id')
                        ->from('counselor_assignments')
                        ->where('counselor_id', $counselorId)
                        ->where('status', 'active');
                });
            })
            ->with(['user', 'skills'])
            ->latest()
            ->get();

        return view('livewire.counselor.validation-experiences', compact('pending'));
    }
}
