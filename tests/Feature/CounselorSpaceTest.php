<?php

namespace Tests\Feature;

use App\Livewire\Counselor\OrientationSessions;
use App\Livewire\Counselor\StudentDossier;
use App\Livewire\Counselor\ValidationExperiences;
use App\Models\CounselorNote;
use App\Models\Experience;
use App\Models\OrientationSession;
use App\Models\User;
use Livewire\Livewire;
use Tests\TestCase;

class CounselorSpaceTest extends TestCase
{
    public function test_counselor_dashboard_lists_assigned_students(): void
    {
        $counselor = User::where('email', 'conseiller@ma-orientation.ci')->first();

        $this->actingAs($counselor)
            ->get('/conseiller')
            ->assertOk()
            ->assertSee('Élèves suivis', false)
            ->assertSee('Élève Test', false)
            ->assertSee('Voir dossier', false)
            ->assertSee('Planifier séance', false);
    }

    public function test_counselor_can_open_student_dossier_and_save_a_note(): void
    {
        $counselor = User::where('email', 'conseiller@ma-orientation.ci')->first();
        $student = User::where('email', 'eleve@ma-orientation.ci')->first();

        $this->actingAs($counselor)
            ->get('/conseiller/eleves/'.$student->id)
            ->assertOk()
            ->assertSee('Dossier élève', false)
            ->assertSee('Notes par matière', false)
            ->assertSee('CAP PARCOURS', false)
            ->assertSee('Mathématiques', false);

        Livewire::actingAs($counselor)
            ->test(StudentDossier::class, ['student' => $student])
            ->set('noteBody', 'Poursuis tes efforts en SVT et prépare tes questions pour la séance post-BAC.')
            ->set('visibleToParent', true)
            ->call('saveNote')
            ->assertHasNoErrors();

        $this->assertTrue(
            CounselorNote::where('student_id', $student->id)
                ->where('body', 'Poursuis tes efforts en SVT et prépare tes questions pour la séance post-BAC.')
                ->exists()
        );
    }

    public function test_counselor_can_plan_and_complete_an_orientation_session(): void
    {
        $counselor = User::where('email', 'conseiller@ma-orientation.ci')->first();
        $student = User::where('email', 'eleve@ma-orientation.ci')->first();

        Livewire::actingAs($counselor)
            ->test(OrientationSessions::class)
            ->call('openForm')
            ->set('studentId', $student->id)
            ->set('scheduledAt', now()->addDays(3)->format('Y-m-d\TH:i'))
            ->set('subject', 'Préparation des concours')
            ->set('notes', 'Préparer le dossier INP-HB.')
            ->call('save')
            ->assertHasNoErrors();

        $session = OrientationSession::where('subject', 'Préparation des concours')->first();
        $this->assertNotNull($session);
        $this->assertSame('planned', $session->status);

        Livewire::actingAs($counselor)
            ->test(OrientationSessions::class)
            ->call('markCompleted', $session->id);

        $this->assertSame('completed', $session->fresh()->status);
    }

    public function test_counselor_can_validate_a_pending_experience(): void
    {
        $counselor = User::where('email', 'conseiller@ma-orientation.ci')->first();
        $experience = Experience::where('title', 'Stage d\'observation en laboratoire')->first();
        $this->assertNotNull($experience);
        $this->assertSame('submitted', $experience->status);

        Livewire::actingAs($counselor)
            ->test(ValidationExperiences::class)
            ->assertSee('Stage d\'observation en laboratoire')
            ->call('openReview', $experience->id)
            ->set('comment', 'Bon projet, bien documenté')
            ->call('validateExperience')
            ->assertHasNoErrors();

        $this->assertSame('validated', $experience->fresh()->status);
        $this->assertSame('Bon projet, bien documenté', $experience->fresh()->counselor_comment);
    }

    public function test_parent_cannot_open_counselor_space(): void
    {
        $parent = User::where('email', 'parent@ma-orientation.ci')->first();

        $this->actingAs($parent)->get('/conseiller')->assertForbidden();
    }
}
