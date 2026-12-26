<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class RolePagesSmokeTest extends TestCase
{
    public function test_guest_pages_are_reachable(): void
    {
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
        $this->get('/forgot-password')->assertOk();
        $this->get('/')->assertRedirect('/dashboard');
    }

    public function test_student_pages_are_reachable(): void
    {
        $user = User::where('email', 'eleve@ma-orientation.ci')->first();
        $this->assertNotNull($user, 'Le compte élève de démo doit exister (php artisan db:seed).');

        $this->actingAs($user);

        $this->get('/dashboard')->assertRedirect('/eleve');

        foreach ([
            '/eleve',
            '/eleve/resultats',
            '/eleve/cap-parcours',
            '/eleve/progression',
            '/eleve/recommandations',
            '/eleve/quiz',
            '/eleve/etablissements',
            '/eleve/ressources',
        ] as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_counselor_pages_are_reachable(): void
    {
        $user = User::where('email', 'conseiller@ma-orientation.ci')->first();
        $this->assertNotNull($user);

        $this->actingAs($user);

        $this->get('/dashboard')->assertRedirect('/conseiller/validation');
        $this->get('/conseiller/validation')->assertOk();
    }

    public function test_admin_pages_are_reachable(): void
    {
        $user = User::where('email', 'admin@ma-orientation.ci')->first();
        $this->assertNotNull($user);

        $this->actingAs($user);

        foreach ([
            '/admin/utilisateurs',
            '/admin/ressources',
            '/admin/liaisons-parents',
            '/admin/affectations',
            '/admin/audit',
        ] as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_parent_pages_are_reachable(): void
    {
        $user = User::where('email', 'parent@ma-orientation.ci')->first();
        $this->assertNotNull($user);

        $this->actingAs($user);

        $this->get('/dashboard')->assertRedirect('/parent');
        $this->get('/parent')->assertOk();
        $this->get('/parent/alertes')->assertOk();
    }
}
