<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_redirects_root_to_login_when_guest(): void
    {
        // '/' always redirects to dashboard, which itself redirects guests to login.
        $response = $this->get('/');
        $response->assertRedirect(route('dashboard'));

        $response = $this->get('/dashboard');
        $response->assertRedirect(route('login'));
    }
}
