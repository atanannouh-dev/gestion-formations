<?php

namespace Tests\Feature;

use Tests\TestCase;

class CheckAgeMiddlewareTest extends TestCase
{
    public function test_age_over_18_can_access_the_aff_route_and_see_the_greeting(): void
    {
        $this->get('/aff/19')
            ->assertOk()
            ->assertSee('Hello Nouh, your age is 19');
    }

    public function test_age_18_can_access_the_aff_route_without_the_greeting(): void
    {
        $this->get('/aff/18')
            ->assertOk()
            ->assertDontSee('Hello Nouh');
    }

    public function test_age_17_is_forbidden_from_the_aff_route(): void
    {
        $this->get('/aff/17')->assertForbidden();
    }

    public function test_age_under_17_is_forbidden_from_the_aff_route(): void
    {
        $this->get('/aff/16')->assertForbidden();
    }

    public function test_morocco_country_can_access_the_aff_route(): void
    {
        $this->get('/aff/19/Morocco')
            ->assertOk()
            ->assertSee('your country Morocco');
    }

    public function test_other_countries_are_forbidden_from_the_aff_route(): void
    {
        $this->get('/aff/19/France')->assertForbidden();
    }
}
