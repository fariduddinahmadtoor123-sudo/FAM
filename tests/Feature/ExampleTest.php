<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_home_redirects_to_the_control_room(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/admin');
    }
}
