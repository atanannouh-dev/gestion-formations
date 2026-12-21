<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_homepage_links_to_formations_and_demands(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Apprenez.');
        $response->assertSee(route('formations'), false);
        $response->assertSee(route('demandes.create'), false);
    }
}
