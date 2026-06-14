<?php

namespace Tests\Feature;

use App\Models\Claim;
use App\Models\ServiceProvider;
use App\Models\ServiceProviderWalletTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPortalPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_admin_index_pages_render_without_errors(): void
    {
        $admin = User::where('email', 'admin@aidplus.test')->firstOrFail();

        $this->actingAs($admin);

        foreach ([
            route('admin.users.index'),
            route('admin.roles.index'),
            route('admin.service-providers.index'),
            route('admin.brokers.index'),
            route('admin.clients.index'),
            route('admin.insurance-categories.index'),
            route('admin.insurance-services.index'),
            route('admin.zones.index'),
            route('admin.areas.index'),
            route('admin.claims.index'),
            route('admin.goods.index'),
            route('admin.orders.index'),
            route('admin.wallets.index'),
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_admin_claim_show_page_renders_with_uuid_route(): void
    {
        $admin = User::where('email', 'admin@aidplus.test')->firstOrFail();
        $claim = Claim::query()->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.claims.show', $claim))
            ->assertOk();
    }

    public function test_admin_module_access_pages_render_for_service_provider(): void
    {
        $admin = User::where('email', 'admin@aidplus.test')->firstOrFail();
        $serviceProvider = ServiceProvider::query()->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.organization-users.index', ['service-providers', $serviceProvider]))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.module-roles.index', ['service-providers', $serviceProvider]))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.wallets.show', $serviceProvider))
            ->assertOk();
    }

    public function test_client_portal_can_view_linked_broker_page(): void
    {
        $clientUser = User::where('email', 'client.user@aidplus.test')->firstOrFail();

        $this->actingAs($clientUser)
            ->get(route('client.broker.show'))
            ->assertOk();
    }

    public function test_marking_an_approved_claim_as_paid_credits_the_provider_wallet(): void
    {
        $admin = User::where('email', 'admin@aidplus.test')->firstOrFail();
        $claim = Claim::where('status', 'approved')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.claims.markAsPaid', $claim))
            ->assertRedirect();

        $this->assertDatabaseHas('service_provider_wallet_transactions', [
            'claim_id' => $claim->id,
            'type' => 'claim_credit',
        ]);

        $this->assertTrue(
            ServiceProviderWalletTransaction::where('claim_id', $claim->id)
                ->where('type', 'claim_credit')
                ->exists()
        );
    }

    public function test_admin_api_login_returns_a_clear_error_when_passport_clients_are_missing(): void
    {
        $this->postJson('/api/v1/admin/auth/login', [
            'email' => 'admin@aidplus.test',
            'password' => 'password',
            'device_name' => 'aidplus-admin-mobile',
        ])
            ->assertStatus(503)
            ->assertJson([
                'status' => 'error',
                'message' => 'API authentication is not configured on this server. Run php artisan passport:install --force and try again.',
            ]);
    }
}
