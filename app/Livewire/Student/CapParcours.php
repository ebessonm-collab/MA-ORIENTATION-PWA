<?php

namespace App\Livewire\Student;

use Livewire\Component;
use App\Models\Experience;
use App\Models\Skill;
use App\Services\GamificationService;
use App\Notifications\ParentAlert;
use Illuminate\Support\Facades\Auth;

class CapParcours extends Component
{
    public $title = '';
    public $description = '';
    public $type = 'scolaire';
    public $selectedSkills = [];

    public function save()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:scolaire,extra,stage,projet',
        ]);

        $experience = Experience::create([
            'user_id' => Auth::id(),
            'title' => $this->title,
            'description' => $this->description,
            'type' => $this->type,
            'status' => 'submitted',
        ]);

        if (!empty($this->selectedSkills)) {
            $experience->skills()->sync($this->selectedSkills);
        }

        // Points idempotents (une seule fois par expérience)
        GamificationService::awardPoints(
            Auth::user(),
            15,
            'Ajout d\'une expérience CAP PARCOURS',
            'experience',
            $experience->id
        );

        // Alerte uniquement aux parents avec liaison validée
        foreach (Auth::user()->parents()->wherePivot('status', 'validee')->get() as $parent) {
            $parent->notify(new ParentAlert(
                'Nouvelle expérience CAP PARCOURS',
                Auth::user()->name . ' a ajouté une expérience : ' . $this->title,
                'experience'
            ));
        }

        $this->reset(['title', 'description', 'type', 'selectedSkills']);
        session()->flash('success', 'Expérience ajoutée au CAP PARCOURS.');
    }

    public function render()
    {
        $experiences = Experience::where('user_id', Auth::id())
            ->with('skills')
            ->latest()
            ->get();

        $skills = Skill::orderBy('name')->get();

        return view('livewire.student.cap-parcours', compact('experiences', 'skills'));
    }
}
