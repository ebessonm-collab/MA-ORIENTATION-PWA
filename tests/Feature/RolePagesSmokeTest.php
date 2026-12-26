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
        $this->get('/')->assertOk()->assertSee('Ton avenir ne se choisit pas au hasard.', false);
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

        $this->get('/eleve')
            ->assertSee('Bonjour, '.$user->name, false)
            ->assertSee('Mon parcours en un coup d\'œil', false)
            ->assertSee('/images/auth-campus.webp', false);
    }

    public function test_counselor_pages_are_reachable(): void
    {
        $user = User::where('email', 'conseiller@ma-orientation.ci')->first();
        $this->assertNotNull($user);

        $this->actingAs($user);

        $this->get('/dashboard')->assertRedirect('/conseiller');
        $this->get('/conseiller')->assertOk()->assertSee('Tableau de bord Conseiller', false);
        $this->get('/conseiller/eleves')->assertOk()->assertSee('Mes élèves', false);
        $this->get('/conseiller/seances')->assertOk()->assertSee('Séances d\'orientation', false);
        $this->get('/conseiller/validation')->assertOk()->assertSee('Validation des expériences CAP PARCOURS', false);
        $this->get('/conseiller/validations')->assertOk();
    }

    public function test_admin_pages_are_reachable(): void
    {
        $user = User::where('email', 'admin@ma-orientation.ci')->first();
        $this->assertNotNull($user);

        $this->actingAs($user);

        $this->get('/dashboard')->assertRedirect('/admin');

        foreach ([
            '/admin',
            '/admin/utilisateurs',
            '/admin/etablissements',
            '/admin/formations',
            '/admin/metiers',
            '/admin/ressources',
            '/admin/liaisons-parents',
            '/admin/affectations',
            '/admin/audit',
        ] as $uri) {
            $this->get($uri)->assertOk();
        }

        $this->get('/admin')->assertSee('Tableau de bord Administrateur', false);
        $this->get('/admin/utilisateurs')->assertSee('Gestion des utilisateurs', false);
    }

    public function test_parent_pages_are_reachable(): void
    {
        $user = User::where('email', 'parent@ma-orientation.ci')->first();
        $this->assertNotNull($user);

        $this->actingAs($user);

        $this->get('/dashboard')->assertRedirect('/parent');
        $this->get('/parent')->assertOk()->assertSee('Espace Parent', false);
        $this->get('/parent/alertes')->assertOk()->assertSee('Alertes', false);
    }
}
