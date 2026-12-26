<?php

namespace Tests\Feature;

use Livewire\Livewire;
use Tests\TestCase;
use App\Livewire\Auth\Login;

class AuthLoginTest extends TestCase
{
    public function test_demo_admin_can_login_with_email(): void
    {
        Livewire::test(Login::class)
            ->set('identifier', 'admin@ma-orientation.ci')
            ->set('password', 'password')
            ->call('login')
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
    }

    public function test_demo_student_can_login_with_matricule(): void
    {
        Livewire::test(Login::class)
            ->set('identifier', '2024-ABJ-12345')
            ->set('password', 'password')
            ->call('login')
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
    }
}
