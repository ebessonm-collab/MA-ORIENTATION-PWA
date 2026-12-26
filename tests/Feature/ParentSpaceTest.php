<?php

namespace Tests\Feature;

use App\Livewire\Parent\Dashboard;
use App\Livewire\Parent\Notifications;
use App\Models\User;
use Livewire\Livewire;
use Tests\TestCase;

class ParentSpaceTest extends TestCase
{
    public function test_parent_dashboard_shows_linked_child_progress_and_guidance(): void
    {
        $parent = User::where('email', 'parent@ma-orientation.ci')->first();
        $child = User::where('email', 'eleve@ma-orientation.ci')->first();

        $this->actingAs($parent)
            ->get('/parent')
            ->assertOk()
            ->assertSee('Espace Parent', false)
            ->assertSee('Progression scolaire autorisée', false)
            ->assertSee('Moyenne générale', false)
            ->assertSee('Objectif / Projet d\'avenir exploré', false)
            ->assertSee('Conseils & notes du conseiller', false)
            ->assertSee($child->name)
            ->assertSee('Awa Koné')
            ->assertSee('Lycée Moderne d\'Abidjan');
    }

    public function test_parent_can_switch_between_linked_children(): void
    {
        $parent = User::where('email', 'parent@ma-orientation.ci')->first();
        $second = User::where('email', 'awa.kone@ma-orientation.ci')->first();

        Livewire::actingAs($parent)
            ->test(Dashboard::class)
            ->assertSee('Élève Test')
            ->call('selectChild', $second->id)
            ->assertSee('Awa Koné')
            ->assertSee('Lycée Sainte Marie d\'Abidjan');
    }

    public function test_parent_can_filter_and_mark_alerts_as_read(): void
    {
        $parent = User::where('email', 'parent@ma-orientation.ci')->first();
        $notification = $parent->unreadNotifications()->first();
        $this->assertNotNull($notification);

        $this->actingAs($parent)
            ->get('/parent/alertes')
            ->assertOk()
            ->assertSee('Séance d\'orientation planifiée');

        Livewire::actingAs($parent)
            ->test(Notifications::class)
            ->set('filter', 'session')
            ->assertSee('Séance d\'orientation planifiée')
            ->call('markAsRead', $notification->id);

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_student_cannot_open_parent_space(): void
    {
        $student = User::where('email', 'eleve@ma-orientation.ci')->first();

        $this->actingAs($student)->get('/parent')->assertForbidden();
    }
}
