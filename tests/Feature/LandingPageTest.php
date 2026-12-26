<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    public function test_guest_sees_public_landing_content(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Construis ton avenir', false);
        $response->assertSee('NOTRE MISSION', false);
        $response->assertSee('Bien plus qu\'une plateforme d\'orientation.', false);
        $response->assertSee('COMMENT ÇA MARCHE ?', false);
        $response->assertSee('LES OUTILS DU PARCOURS', false);
        $response->assertSee('ÉCOSYSTÈME ÉDUCATIF', false);
        $response->assertSee('Prêt à explorer ton avenir ?', false);
        $response->assertSee('Abidjan, Côte d\'Ivoire', false);
        $response->assertSee('/images/hero-abidjan-students.webp', false);
        $response->assertSee('/images/logo-mao-mark.png', false);
        $response->assertSee(route('login'), false);
        $response->assertSee(route('register'), false);
    }

    public function test_login_and_register_routes_remain_available(): void
    {
        $this->get('/login')->assertOk()->assertSee('Accès rapide démonstration', false);
        $this->get('/register')->assertOk()->assertSee('Créer un compte', false);
    }

    public function test_authenticated_user_can_open_landing_and_reach_dashboard(): void
    {
        $user = User::where('email', 'eleve@ma-orientation.ci')->first();
        $this->assertNotNull($user);

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('Mon espace', false);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertRedirect('/eleve');
    }
}
