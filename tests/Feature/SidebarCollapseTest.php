<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SidebarCollapseTest extends TestCase
{
    use RefreshDatabase;

    public function test_sidebar_includes_floating_tooltip_elements_and_alpine_state(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/dashboard');

        $response->assertOk();
        $response->assertSee('floatingMenu');
        $response->assertSee('showFloating');
        $response->assertSee('hideFloating');
        $response->assertSee('Dashboard');
    }
}
