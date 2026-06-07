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
}
