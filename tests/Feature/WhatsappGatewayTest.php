<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WhatsappGatewayTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminRole = Role::create(['name' => 'admin']);
        $this->admin = User::factory()->create(['role_id' => $this->adminRole->id, 'role' => 'admin']);
    }

    public function test_non_admin_cannot_access_gateway_page()
    {
        $teacher = User::factory()->create(['role' => 'teacher']);

        $this->actingAs($teacher)->get(route('whatsapp-gateway.index'))->assertForbidden();
    }

    public function test_admin_can_view_gateway_page()
    {
        $this->actingAs($this->admin)->get(route('whatsapp-gateway.index'))
            ->assertOk()
            ->assertSee('WhatsApp Gateway')
            ->assertSee('Kirim Pesan Uji Coba');
    }

    public function test_admin_can_send_test_message()
    {
        Setting::create(['key' => 'wa_fonnte_token', 'group' => 'whatsapp_gateway', 'value' => 'good-token', 'type' => 'string']);

        Http::fake([
            'https://api.fonnte.com/*' => Http::response(['status' => true]),
        ]);

        $this->actingAs($this->admin)->postJson(route('whatsapp-gateway.test'), [
            'number' => '081234567890',
            'message' => 'Test pesan',
        ])->assertOk()
            ->assertJson([
                'status' => true,
            ]);

        Http::assertSent(function ($request) {
            return str_contains($request->url(), 'api.fonnte.com/send')
                && $request['target'] === '6281234567890';
        });
    }

    public function test_admin_send_test_returns_failure_when_api_fails()
    {
        Setting::create(['key' => 'wa_fonnte_token', 'group' => 'whatsapp_gateway', 'value' => 'good-token', 'type' => 'string']);

        Http::fake([
            'https://api.fonnte.com/*' => Http::response(['status' => false]),
        ]);

        $this->actingAs($this->admin)->postJson(route('whatsapp-gateway.test'), [
            'number' => '081234567890',
            'message' => 'Test pesan',
        ])->assertOk()
            ->assertJson([
                'status' => false,
            ]);
    }

    public function test_send_test_requires_number_and_message()
    {
        $this->actingAs($this->admin)->post(route('whatsapp-gateway.test'), [
            'number' => '081234567890',
        ])->assertSessionHasErrors('message');

        $this->actingAs($this->admin)->post(route('whatsapp-gateway.test'), [
            'message' => 'Test',
        ])->assertSessionHasErrors('number');
    }
}
