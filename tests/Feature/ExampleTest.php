<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Test that the homepage redirects to login.
     */
    public function test_the_application_redirects_to_login(): void
    {
        $response = $this->get('/');

        // Homepage redirects to login page
        $response->assertRedirect('/login');
    }
}
