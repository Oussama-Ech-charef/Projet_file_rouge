<?php

namespace Tests\Feature;

use Tests\TestCase;

class HelloWorldTest extends TestCase
{
    public function test_hello_route_returns_successful_response(): void
    {
        $response = $this->get('/hello');

        $response->assertStatus(200);
        $response->assertSee('SyndicPro — Gestion de Syndic & Copropriété');
        $response->assertSee('Sprint 0 opérationnel');
    }
}
