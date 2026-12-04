<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsBannerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_banner_settings_page(): void
    {
        $response = $this->get(route('settings.banner'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_banner_settings_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('settings.banner'));

        $response->assertOk()
            ->assertViewIs('settings::banner')
            ->assertSee('Banner Settings');
    }
}
