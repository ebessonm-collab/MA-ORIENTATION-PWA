<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use App\Models\Career;
use App\Models\Establishment;
use App\Models\Experience;
use App\Models\OrientationSession;
use App\Models\Resource;
use App\Models\TrainingProgram;
use App\Models\User;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $roleCounts = [
            'eleve' => User::role('eleve')->count(),
            'parent' => User::role('parent')->count(),
            'conseiller' => User::role('conseiller')->count(),
            'admin' => User::role('admin')->count(),
        ];

        $kpis = [
            'users' => User::count(),
            'students' => $roleCounts['eleve'],
            'counselors' => $roleCounts['conseiller'],
            'parents' => $roleCounts['parent'],
            'establishments' => Establishment::count(),
            'trainings' => TrainingProgram::count(),
            'careers' => Career::count(),
            'opportunities' => Resource::where('category', 'opportunite')->count() ?: Resource::count(),
            'experiences' => Experience::count(),
            'validatedExperiences' => Experience::where('status', 'validated')->count(),
            'sessions' => OrientationSession::count(),
        ];

        $activity = AuditLog::with('user')->latest()->take(8)->get();

        $modules = [
            ['route' => 'admin.users', 'label' => 'Utilisateurs', 'hint' => 'Comptes et rôles'],
            ['route' => 'admin.establishments', 'label' => 'Établissements', 'hint' => 'Universités et écoles'],
            ['route' => 'admin.formations', 'label' => 'Formations', 'hint' => 'Catalogue des formations'],
            ['route' => 'admin.careers', 'label' => 'Métiers', 'hint' => 'Fiches métiers'],
            ['route' => 'admin.resources', 'label' => 'Ressources & opportunités', 'hint' => 'Documents et concours'],
            ['route' => 'admin.parent-links', 'label' => 'Liaisons parents-élèves', 'hint' => 'Demandes familiales'],
            ['route' => 'admin.assignments', 'label' => 'Affectations conseillers', 'hint' => 'Suivi des élèves'],
            ['route' => 'admin.audit', 'label' => 'Journal d\'audit', 'hint' => 'Actions sensibles'],
        ];

        return view('livewire.admin.dashboard', compact('kpis', 'roleCounts', 'activity', 'modules'));
    }
}
