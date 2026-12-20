<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ControlRoomTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_control_room_to_login(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect('/admin/login');
    }

    public function test_login_page_is_shown_to_guests(): void
    {
        $response = $this->get('/admin/login');

        $response->assertOk();
        $response->assertSee('FAM');
    }

    public function test_authenticated_user_can_open_control_room(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/admin');

        $response->assertOk();
        $response->assertSee('Control Room');
        $response->assertSee('FAM Control Room');
    }
}
