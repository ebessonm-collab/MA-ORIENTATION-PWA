<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_application_returns_the_public_landing_page(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('MA-ORIENTATION', false);
        $response->assertSee('Ton avenir ne se choisit pas au hasard.', false);
    }

    public function test_login_page_is_reachable(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
    }
}
