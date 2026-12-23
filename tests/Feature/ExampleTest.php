<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $this->get('/')->assertOk();
        $this->get('/')->assertSee('Selangor Sentiment');
        $this->get('/dashboard')->assertOk();
        $this->get('/import/facebook')->assertRedirect('/login');
        $this->get('/login')->assertOk();
    }
}
