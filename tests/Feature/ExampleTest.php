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
        $this->get('/')->assertOk()->assertSee('Selangor');
        $this->get('/dashboard')->assertOk()->assertSee('Public Feedback Dashboard');
        $this->get('/import/facebook')->assertRedirect('/admin/facebook-import');
        $this->get('/login')->assertRedirect('/admin/login');
    }
}
