<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_navigation_links_point_to_existing_pages(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('<h1>About</h1>', false)
            ->assertSee('href="'.route('home').'"', false)
            ->assertSee('href="'.route('contact').'"', false);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="'.route('about').'"', false)
            ->assertSee('href="'.route('contact').'"', false);

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('href="'.route('about').'"', false)
            ->assertSee('href="'.route('home').'"', false);
    }
}
