<?php

namespace Database\Seeders;

use App\Models\Broker;
use App\Models\Claim;
use App\Models\ClaimStatusHistory;
use App\Models\Client;
use App\Models\Good;
use App\Models\Role;
use App\Models\ServiceProvider;
use App\Models\ServiceProviderOrder;
use App\Models\ServiceProviderOrderItem;
use App\Models\User;
use App\Services\ServiceProviders\ServiceProviderWalletService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SampledataProvider extends Seeder
{
    public function run(): void
    {
        $admin = User::findOrFail(1);
        $walletService = app(ServiceProviderWalletService::class);

        $providers = [
            'SP-REG-001' => ['name' => 'City Health Clinic', 'provider_type' => 'clinic', 'ownership_type' => 'private', 'phone' => '+256700100001', 'email' => 'info@cityhealth.test', 'address' => '123 Medical Ave', 'district' => 'Central', 'city' => 'Kampala', 'status' => 'active'],
            'SP-REG-002' => ['name' => 'General Hospital', 'provider_type' => 'hospital', 'ownership_type' => 'government', 'phone' => '+256700100002', 'email' => 'admin@generalhospital.test', 'address' => '456 Hospital Road', 'district' => 'Nakawa', 'city' => 'Kampala', 'status' => 'active'],
            'SP-REG-003' => ['name' => 'MediPharm Pharmacy', 'provider_type' => 'pharmacy', 'ownership_type' => 'private', 'phone' => '+256700100003', 'email' => 'contact@medipharm.test', 'address' => '789 Pharmacy Street', 'district' => 'Makindye', 'city' => 'Kampala', 'status' => 'active'],
        ];

        foreach ($providers as $registrationNumber => $data) {
            $serviceProviders[$registrationNumber] = ServiceProvider::updateOrCreate(
                ['registration_number' => $registrationNumber],
                $data + ['notes' => 'Seeded sample provider', 'created_by' => $admin->id, 'updated_by' => $admin->id]
            );
        }

        $brokers = [
            'BR-REG-001' => ['broker_type' => 'company', 'name' => 'Insurance Brokers Ltd', 'company_name' => 'Insurance Brokers Ltd', 'phone' => '+256700200001', 'email' => 'info@insurancebrokers.test', 'address' => '321 Broker Lane', 'district' => 'Central', 'city' => 'Kampala', 'status' => 'active'],
            'BR-REG-002' => ['broker_type' => 'individual', 'name' => 'John Smith', 'national_id' => 'CM-1002', 'phone' => '+256700200002', 'email' => 'john.smith@brokers.test', 'address' => '654 Agent Road', 'district' => 'Wakiso', 'city' => 'Kampala', 'status' => 'active'],
        ];

        foreach ($brokers as $registrationNumber => $data) {
            $brokerRecords[$registrationNumber] = Broker::updateOrCreate(
                ['registration_number' => $registrationNumber],
                $data + ['notes' => 'Seeded sample broker', 'created_by' => $admin->id, 'updated_by' => $admin->id]
            );
        }

        $clients = [
            'jane.doe@aidplus.test' => ['client_type' => 'individual', 'first_name' => 'Jane', 'last_name' => 'Doe', 'gender' => 'female', 'date_of_birth' => '1990-05-15', 'phone' => '+256700300001', 'email' => 'jane.doe@aidplus.test', 'address' => '111 Client Street', 'district' => 'Central', 'city' => 'Kampala', 'broker_id' => $brokerRecords['BR-REG-001']->id, 'status' => 'active'],
            'bob.johnson@aidplus.test' => ['client_type' => 'individual', 'first_name' => 'Bob', 'last_name' => 'Johnson', 'gender' => 'male', 'date_of_birth' => '1985-08-20', 'phone' => '+256700300002', 'email' => 'bob.johnson@aidplus.test', 'address' => '222 Client Avenue', 'district' => 'Nakawa', 'city' => 'Kampala', 'broker_id' => $brokerRecords['BR-REG-002']->id, 'status' => 'active'],
            'corp@acme.test' => ['client_type' => 'company', 'company_name' => 'Acme Corporation', 'registration_number' => 'CR-001', 'contact_person_name' => 'Alice Williams', 'contact_person_phone' => '+256700300003', 'contact_person_email' => 'alice@acme.test', 'phone' => '+256700300004', 'email' => 'corp@acme.test', 'address' => '333 Corporate Blvd', 'district' => 'Wakiso', 'city' => 'Kampala', 'broker_id' => $brokerRecords['BR-REG-001']->id, 'status' => 'active'],
        ];

        foreach ($clients as $email => $data) {
            $clientRecords[$email] = Client::updateOrCreate(
                ['email' => $email],
                $data + ['notes' => 'Seeded sample client', 'created_by' => $admin->id, 'updated_by' => $admin->id]
            );
        }

        $providerRolePermissions = Role::findOrFail(3)->permissions()->pluck('id')->all();
        $brokerRolePermissions = Role::findOrFail(4)->permissions()->pluck('id')->all();
        $clientRolePermissions = Role::findOrFail(6)->permissions()->pluck('id')->all();

        $sampleProviderRole = Role::updateOrCreate(
            [
                'module' => 'service_provider',
                'service_provider_id' => $serviceProviders['SP-REG-001']->id,
                'title' => 'Provider Operations Manager',
            ],
            [
                'description' => 'Seeded service provider manager role',
                'created_by' => $admin->id,
                'updated_by' => $admin->id,
            ]
        );
        $sampleProviderRole->permissions()->sync($providerRolePermissions);

        $sampleBrokerRole = Role::updateOrCreate(
            [
                'module' => 'broker',
                'broker_id' => $brokerRecords['BR-REG-001']->id,
                'title' => 'Broker Operations Manager',
            ],
            [
                'description' => 'Seeded broker manager role',
                'created_by' => $admin->id,
                'updated_by' => $admin->id,
            ]
        );
        $sampleBrokerRole->permissions()->sync($brokerRolePermissions);

        $sampleClientRole = Role::updateOrCreate(
            [
                'module' => 'client',
                'client_id' => $clientRecords['jane.doe@aidplus.test']->id,
                'title' => 'Client Account Manager',
            ],
            [
                'description' => 'Seeded client account role',
                'created_by' => $admin->id,
                'updated_by' => $admin->id,
            ]
        );
        $sampleClientRole->permissions()->sync($clientRolePermissions);

        $portalUsers = [
            ['email' => 'provider.manager@aidplus.test', 'name' => 'Provider Manager', 'user_type' => 'service_provider', 'service_provider_id' => $serviceProviders['SP-REG-001']->id, 'roles' => [$sampleProviderRole->id]],
            ['email' => 'broker.manager@aidplus.test', 'name' => 'Broker Manager', 'user_type' => 'broker', 'broker_id' => $brokerRecords['BR-REG-001']->id, 'roles' => [$sampleBrokerRole->id]],
            ['email' => 'client.user@aidplus.test', 'name' => 'Client User', 'user_type' => 'client', 'client_id' => $clientRecords['jane.doe@aidplus.test']->id, 'roles' => [$sampleClientRole->id]],
        ];

        foreach ($portalUsers as $portalUser) {
            $user = User::updateOrCreate(
                ['email' => $portalUser['email']],
                [
                    'name' => $portalUser['name'],
                    'second_name' => 'Seeded',
                    'password' => Hash::make('password'),
                    'username' => str($portalUser['email'])->before('@')->slug(),
                    'phonenumber' => '+256799000000',
                    'status' => '1',
                    'type' => 'user',
                    'user_type' => $portalUser['user_type'],
                    'service_provider_id' => $portalUser['service_provider_id'] ?? null,
                    'broker_id' => $portalUser['broker_id'] ?? null,
                    'client_id' => $portalUser['client_id'] ?? null,
                ]
            );

            $user->roles()->sync($portalUser['roles']);
        }

        $claims = [
            'CLM-2026-000001' => ['service_provider_id' => $serviceProviders['SP-REG-001']->id, 'client_id' => $clientRecords['jane.doe@aidplus.test']->id, 'broker_id' => $brokerRecords['BR-REG-001']->id, 'service_date' => '2026-05-01', 'claim_date' => '2026-05-02', 'service_description' => 'General consultation and blood tests', 'diagnosis' => 'Routine checkup - no issues found', 'amount_claimed' => 150.00, 'status' => 'approved', 'amount_approved' => 150.00, 'submitted_by' => $admin->id, 'submitted_at' => '2026-05-02 10:00:00', 'reviewed_by' => $admin->id, 'reviewed_at' => '2026-05-03 14:00:00', 'approved_by' => $admin->id, 'approved_at' => '2026-05-04 09:00:00'],
            'CLM-2026-000002' => ['service_provider_id' => $serviceProviders['SP-REG-002']->id, 'client_id' => $clientRecords['bob.johnson@aidplus.test']->id, 'broker_id' => $brokerRecords['BR-REG-002']->id, 'service_date' => '2026-05-10', 'claim_date' => '2026-05-11', 'service_description' => 'Emergency room visit and treatment', 'diagnosis' => 'Minor fracture - left wrist', 'amount_claimed' => 520.00, 'status' => 'submitted', 'submitted_by' => $admin->id, 'submitted_at' => '2026-05-11 08:30:00'],
            'CLM-2026-000003' => ['service_provider_id' => $serviceProviders['SP-REG-003']->id, 'client_id' => $clientRecords['corp@acme.test']->id, 'broker_id' => $brokerRecords['BR-REG-001']->id, 'service_date' => '2026-05-15', 'claim_date' => '2026-05-16', 'service_description' => 'Prescription medication dispensed', 'amount_claimed' => 85.50, 'status' => 'paid', 'amount_approved' => 85.50, 'submitted_by' => $admin->id, 'submitted_at' => '2026-05-16 11:00:00', 'reviewed_by' => $admin->id, 'reviewed_at' => '2026-05-17 10:00:00', 'approved_by' => $admin->id, 'approved_at' => '2026-05-18 09:00:00', 'paid_by' => $admin->id, 'paid_at' => '2026-05-20 14:00:00'],
            'CLM-2026-000004' => ['service_provider_id' => $serviceProviders['SP-REG-001']->id, 'client_id' => $clientRecords['jane.doe@aidplus.test']->id, 'broker_id' => $brokerRecords['BR-REG-001']->id, 'service_date' => '2026-05-20', 'claim_date' => '2026-05-21', 'service_description' => 'Dental cleaning and examination', 'amount_claimed' => 200.00, 'status' => 'draft'],
            'CLM-2026-000005' => ['service_provider_id' => $serviceProviders['SP-REG-002']->id, 'client_id' => $clientRecords['bob.johnson@aidplus.test']->id, 'broker_id' => $brokerRecords['BR-REG-002']->id, 'service_date' => '2026-05-25', 'claim_date' => '2026-05-26', 'service_description' => 'Specialist consultation - cardiology', 'diagnosis' => 'Follow-up required', 'amount_claimed' => 350.00, 'status' => 'rejected', 'rejection_reason' => 'Missing specialist referral documentation', 'submitted_by' => $admin->id, 'submitted_at' => '2026-05-26 09:00:00', 'reviewed_by' => $admin->id, 'reviewed_at' => '2026-05-28 11:00:00'],
        ];

        foreach ($claims as $claimNumber => $data) {
            $claim = Claim::updateOrCreate(
                ['claim_number' => $claimNumber],
                $data + ['created_by' => $admin->id, 'updated_by' => $admin->id]
            );

            ClaimStatusHistory::updateOrCreate(
                ['claim_id' => $claim->id, 'new_status' => $claim->status],
                ['old_status' => null, 'notes' => 'Seeded status history', 'changed_by' => $admin->id]
            );

            if ($claim->status === 'paid') {
                $walletService->creditClaim($claim, $admin);
            }
        }

        $goods = [
            'AID-GLV-001' => ['name' => 'Examination Gloves', 'unit_of_measure' => 'box', 'unit_price' => 35.00, 'current_stock' => 240, 'reorder_level' => 40, 'status' => 'active', 'description' => 'Disposable nitrile gloves.'],
            'AID-SYR-002' => ['name' => 'Sterile Syringes', 'unit_of_measure' => 'pack', 'unit_price' => 18.50, 'current_stock' => 180, 'reorder_level' => 30, 'status' => 'active', 'description' => 'Single-use sterile syringes.'],
            'AID-MSK-003' => ['name' => 'Surgical Masks', 'unit_of_measure' => 'box', 'unit_price' => 22.00, 'current_stock' => 320, 'reorder_level' => 50, 'status' => 'active', 'description' => 'Three-ply surgical masks.'],
        ];

        $goodRecords = [];

        foreach ($goods as $sku => $data) {
            $goodRecords[$sku] = Good::updateOrCreate(
                ['sku' => $sku],
                $data + ['created_by' => $admin->id, 'updated_by' => $admin->id]
            );
        }

        $seededOrder = ServiceProviderOrder::updateOrCreate(
            ['order_number' => 'ORD-2026-000001'],
            [
                'service_provider_id' => $serviceProviders['SP-REG-001']->id,
                'total_amount' => 0,
                'status' => 'submitted',
                'notes' => 'Seeded order awaiting approval.',
                'submitted_at' => now(),
                'ordered_by' => User::where('email', 'provider.manager@aidplus.test')->first()?->id,
            ]
        );

        $orderItems = [
            ['good' => $goodRecords['AID-GLV-001'], 'quantity' => 2],
            ['good' => $goodRecords['AID-MSK-003'], 'quantity' => 1],
        ];

        $total = 0;

        foreach ($orderItems as $item) {
            $lineTotal = $item['quantity'] * (float) $item['good']->unit_price;
            $total += $lineTotal;

            ServiceProviderOrderItem::updateOrCreate(
                [
                    'service_provider_order_id' => $seededOrder->id,
                    'good_id' => $item['good']->id,
                ],
                [
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['good']->unit_price,
                    'line_total' => $lineTotal,
                ]
            );
        }

        $seededOrder->update(['total_amount' => $total]);
    }
}
