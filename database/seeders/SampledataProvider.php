<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Broker;
use App\Models\Claim;
use App\Models\ClaimStatusHistory;
use App\Models\Client;
use App\Models\ClientPaymentTransaction;
use App\Models\Good;
use App\Models\InsuranceCategory;
use App\Models\InsuranceService;
use App\Models\ServiceProvider;
use App\Models\ServiceProviderOrder;
use App\Models\ServiceProviderOrderItem;
use App\Models\User;
use App\Models\Zone;
use App\Services\ServiceProviders\ServiceProviderWalletService;
use Illuminate\Database\Seeder;

class SampledataProvider extends Seeder
{
    public function run(): void
    {
        $admin = User::findOrFail(1);
        $walletService = app(ServiceProviderWalletService::class);

        $zones = [
            'CENTRAL' => ['name' => 'Central Zone', 'code' => 'CENTRAL', 'status' => 'active'],
            'GREATER_KAMPALA' => ['name' => 'Greater Kampala', 'code' => 'GKA', 'status' => 'active'],
        ];

        foreach ($zones as $code => $data) {
            $zoneRecords[$code] = Zone::updateOrCreate(['code' => $code], $data + ['created_by' => $admin->id, 'updated_by' => $admin->id]);
        }

        $areas = [
            'KAMPALA_CENTRAL' => ['zone' => 'CENTRAL', 'name' => 'Kampala Central'],
            'NAKAWA' => ['zone' => 'GREATER_KAMPALA', 'name' => 'Nakawa'],
            'MAKINDYE' => ['zone' => 'GREATER_KAMPALA', 'name' => 'Makindye'],
            'WAKISO' => ['zone' => 'GREATER_KAMPALA', 'name' => 'Wakiso'],
        ];

        foreach ($areas as $key => $data) {
            $areaRecords[$key] = Area::updateOrCreate(
                ['zone_id' => $zoneRecords[$data['zone']]->id, 'name' => $data['name']],
                ['status' => 'active', 'created_by' => $admin->id, 'updated_by' => $admin->id]
            );
        }

        $insuranceCategories = [
            'Outpatient' => ['description' => 'Consultation and outpatient medical services.'],
            'Inpatient' => ['description' => 'Hospital admission and inpatient care.'],
            'Pharmacy' => ['description' => 'Prescriptions and dispensed medication.'],
        ];

        foreach ($insuranceCategories as $name => $data) {
            $categoryRecords[$name] = InsuranceCategory::updateOrCreate(
                ['name' => $name],
                $data + ['status' => 'active', 'created_by' => $admin->id, 'updated_by' => $admin->id]
            );
        }

        $insuranceServices = [
            ['category' => 'Outpatient', 'name' => 'General Consultation', 'service_code' => 'OUT-001'],
            ['category' => 'Outpatient', 'name' => 'Dental Cleaning', 'service_code' => 'OUT-002'],
            ['category' => 'Inpatient', 'name' => 'Emergency Admission', 'service_code' => 'INP-001'],
            ['category' => 'Pharmacy', 'name' => 'Prescription Dispensing', 'service_code' => 'PHA-001'],
        ];

        foreach ($insuranceServices as $service) {
            InsuranceService::updateOrCreate(
                [
                    'insurance_category_id' => $categoryRecords[$service['category']]->id,
                    'name' => $service['name'],
                ],
                [
                    'service_code' => $service['service_code'],
                    'status' => 'active',
                    'created_by' => $admin->id,
                    'updated_by' => $admin->id,
                ]
            );
        }

        $providers = [
            'SP-REG-001' => ['name' => 'City Health Clinic', 'provider_type' => 'clinic', 'ownership_type' => 'private', 'phone' => '+256700100001', 'email' => 'info@cityhealth.test', 'address' => '123 Medical Ave', 'district' => 'Central', 'city' => 'Kampala', 'status' => 'active', 'license_issuing_authority' => 'Uganda Medical and Dental Practitioners Council', 'owner_qualifications' => [['name' => 'Dr. Sarah Namusoke', 'qualification_level' => 'MBChB']]], 
            'SP-REG-002' => ['name' => 'General Hospital', 'provider_type' => 'hospital', 'ownership_type' => 'government', 'phone' => '+256700100002', 'email' => 'admin@generalhospital.test', 'address' => '456 Hospital Road', 'district' => 'Nakawa', 'city' => 'Kampala', 'status' => 'active'],
            'SP-REG-003' => ['name' => 'MediPharm Pharmacy', 'provider_type' => 'pharmacy', 'ownership_type' => 'private', 'phone' => '+256700100003', 'email' => 'contact@medipharm.test', 'address' => '789 Pharmacy Street', 'district' => 'Makindye', 'city' => 'Kampala', 'status' => 'active', 'license_issuing_authority' => 'National Drug Authority', 'owner_qualifications' => [['name' => 'Grace Atuhaire', 'qualification_level' => 'B.Pharm']]],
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
            'jane.doe@aidplus.test' => ['client_type' => 'individual', 'first_name' => 'Jane', 'last_name' => 'Doe', 'gender' => 'female', 'date_of_birth' => '1990-05-15', 'phone' => '+256700300001', 'email' => 'jane.doe@aidplus.test', 'address' => '111 Client Street', 'zone_id' => $zoneRecords['CENTRAL']->id, 'area_id' => $areaRecords['KAMPALA_CENTRAL']->id, 'district' => 'Kampala Central', 'city' => 'Kampala', 'broker_id' => $brokerRecords['BR-REG-001']->id, 'status' => 'active'],
            'bob.johnson@aidplus.test' => ['client_type' => 'individual', 'first_name' => 'Bob', 'last_name' => 'Johnson', 'gender' => 'male', 'date_of_birth' => '1985-08-20', 'phone' => '+256700300002', 'email' => 'bob.johnson@aidplus.test', 'address' => '222 Client Avenue', 'zone_id' => $zoneRecords['GREATER_KAMPALA']->id, 'area_id' => $areaRecords['NAKAWA']->id, 'district' => 'Nakawa', 'city' => 'Kampala', 'broker_id' => $brokerRecords['BR-REG-002']->id, 'status' => 'active'],
            'corp@acme.test' => ['client_type' => 'company', 'company_name' => 'Acme Corporation', 'registration_number' => 'CR-001', 'contact_person_name' => 'Alice Williams', 'contact_person_phone' => '+256700300003', 'contact_person_email' => 'alice@acme.test', 'phone' => '+256700300004', 'email' => 'corp@acme.test', 'address' => '333 Corporate Blvd', 'zone_id' => $zoneRecords['GREATER_KAMPALA']->id, 'area_id' => $areaRecords['WAKISO']->id, 'district' => 'Wakiso', 'city' => 'Kampala', 'broker_id' => $brokerRecords['BR-REG-001']->id, 'status' => 'active'],
        ];

        foreach ($clients as $email => $data) {
            $clientRecords[$email] = Client::updateOrCreate(
                ['email' => $email],
                $data + ['notes' => 'Seeded sample client', 'created_by' => $admin->id, 'updated_by' => $admin->id]
            );
        }

        $payments = [
            'PAY-20260608-CLIENT1' => [
                'client' => 'jane.doe@aidplus.test',
                'category' => 'Outpatient',
                'payment_method' => 'mtn_mobile_money',
                'amount' => 125000,
                'currency' => 'UGX',
                'phone_number' => '+256700300001',
                'status' => 'completed',
                'transaction_reference' => 'MTN-REF-0001',
                'provider_reference' => 'AIDPLUS-MM-1001',
                'paid_at' => now()->subDays(5),
                'notes' => 'Outpatient cover top-up.',
            ],
            'PAY-20260608-CLIENT2' => [
                'client' => 'corp@acme.test',
                'category' => 'Inpatient',
                'payment_method' => 'airtel_money',
                'amount' => 350000,
                'currency' => 'UGX',
                'phone_number' => '+256700300004',
                'status' => 'pending',
                'transaction_reference' => 'AIR-REF-0002',
                'notes' => 'Corporate inpatient premium installment.',
            ],
        ];

        foreach ($payments as $reference => $data) {
            ClientPaymentTransaction::updateOrCreate(
                ['reference_number' => $reference],
                [
                    'client_id' => $clientRecords[$data['client']]->id,
                    'insurance_category_id' => $categoryRecords[$data['category']]->id,
                    'payment_method' => $data['payment_method'],
                    'amount' => $data['amount'],
                    'currency' => $data['currency'],
                    'phone_number' => $data['phone_number'],
                    'status' => $data['status'],
                    'transaction_reference' => $data['transaction_reference'] ?? null,
                    'provider_reference' => $data['provider_reference'] ?? null,
                    'paid_at' => $data['paid_at'] ?? null,
                    'notes' => $data['notes'] ?? null,
                    'created_by' => $admin->id,
                    'updated_by' => $admin->id,
                    'meta' => ['seeded' => true],
                ]
            );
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
                'ordered_by' => User::where('email', env('AIDPLUS_PROVIDER_MANAGER_EMAIL', 'provider.manager@aidplus.test'))->first()?->id,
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
