<?php

namespace Database\Seeders;

use App\Models\Broker;
use App\Models\Client;
use App\Models\Role;
use App\Models\ServiceProvider;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class PortalUserAccountsSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => $this->envValue('AIDPLUS_ADMIN_EMAIL', 'admin@aidplus.test')],
            [
                'name' => $this->envValue('AIDPLUS_ADMIN_NAME', 'Aidplus Admin'),
                'second_name' => $this->envValue('AIDPLUS_ADMIN_SECOND_NAME', 'System'),
                'password' => Hash::make($this->requiredPassword('AIDPLUS_ADMIN_PASSWORD', 'password')),
                'remember_token' => null,
                'username' => $this->envValue('AIDPLUS_ADMIN_USERNAME', 'aidplus-admin'),
                'phonenumber' => $this->envValue('AIDPLUS_ADMIN_PHONE', '+256700000001'),
                'status' => '1',
                'type' => 'admin',
                'user_type' => 'admin',
            ]
        );

        $adminRole = Role::where('title', 'Admin')->where('module', 'admin')->first();
        if ($adminRole) {
            $admin->roles()->syncWithoutDetaching([$adminRole->id]);
        }

        $provider = ServiceProvider::updateOrCreate(
            ['registration_number' => $this->envValue('AIDPLUS_PROVIDER_REGISTRATION', 'SP-REG-001')],
            [
                'name' => $this->envValue('AIDPLUS_PROVIDER_NAME', 'City Health Clinic'),
                'provider_type' => $this->envValue('AIDPLUS_PROVIDER_TYPE', 'clinic'),
                'ownership_type' => $this->envValue('AIDPLUS_PROVIDER_OWNERSHIP', 'private'),
                'phone' => $this->envValue('AIDPLUS_PROVIDER_PHONE', '+256700100001'),
                'email' => $this->envValue('AIDPLUS_PROVIDER_ORG_EMAIL', 'info@cityhealth.test'),
                'address' => $this->envValue('AIDPLUS_PROVIDER_ADDRESS', '123 Medical Ave'),
                'district' => $this->envValue('AIDPLUS_PROVIDER_DISTRICT', 'Central'),
                'city' => $this->envValue('AIDPLUS_PROVIDER_CITY', 'Kampala'),
                'status' => 'active',
                'notes' => 'Seeded portal service provider account.',
                'created_by' => $admin->id,
                'updated_by' => $admin->id,
            ]
        );

        $providerRole = $this->ensureScopedRole(
            module: 'service_provider',
            title: $this->envValue('AIDPLUS_PROVIDER_ROLE', 'Provider Operations Manager'),
            foreignKey: 'service_provider_id',
            foreignId: $provider->id,
            permissionSourceTitle: 'Service Provider Manager',
            actor: $admin,
        );

        $providerUser = User::updateOrCreate(
            ['email' => $this->envValue('AIDPLUS_PROVIDER_MANAGER_EMAIL', 'provider.manager@aidplus.test')],
            [
                'name' => $this->envValue('AIDPLUS_PROVIDER_MANAGER_NAME', 'Provider Manager'),
                'second_name' => $this->envValue('AIDPLUS_PROVIDER_MANAGER_SECOND_NAME', 'Seeded'),
                'password' => Hash::make($this->requiredPassword('AIDPLUS_PROVIDER_MANAGER_PASSWORD', 'password')),
                'username' => $this->envValue('AIDPLUS_PROVIDER_MANAGER_USERNAME', 'providermanager'),
                'phonenumber' => $this->envValue('AIDPLUS_PROVIDER_MANAGER_PHONE', '+256799000000'),
                'status' => '1',
                'type' => 'user',
                'user_type' => 'service_provider',
                'service_provider_id' => $provider->id,
                'broker_id' => null,
                'client_id' => null,
            ]
        );
        $providerUser->roles()->sync([$providerRole->id]);

        $broker = Broker::updateOrCreate(
            ['registration_number' => $this->envValue('AIDPLUS_BROKER_REGISTRATION', 'BR-REG-001')],
            [
                'broker_type' => $this->envValue('AIDPLUS_BROKER_TYPE', 'company'),
                'name' => $this->envValue('AIDPLUS_BROKER_NAME', 'Insurance Brokers Ltd'),
                'company_name' => $this->envValue('AIDPLUS_BROKER_COMPANY', 'Insurance Brokers Ltd'),
                'phone' => $this->envValue('AIDPLUS_BROKER_PHONE', '+256700200001'),
                'email' => $this->envValue('AIDPLUS_BROKER_ORG_EMAIL', 'info@insurancebrokers.test'),
                'address' => $this->envValue('AIDPLUS_BROKER_ADDRESS', '321 Broker Lane'),
                'district' => $this->envValue('AIDPLUS_BROKER_DISTRICT', 'Central'),
                'city' => $this->envValue('AIDPLUS_BROKER_CITY', 'Kampala'),
                'status' => 'active',
                'notes' => 'Seeded portal broker account.',
                'created_by' => $admin->id,
                'updated_by' => $admin->id,
            ]
        );

        $brokerRole = $this->ensureScopedRole(
            module: 'broker',
            title: $this->envValue('AIDPLUS_BROKER_ROLE', 'Broker Operations Manager'),
            foreignKey: 'broker_id',
            foreignId: $broker->id,
            permissionSourceTitle: 'Broker Manager',
            actor: $admin,
        );

        $brokerUser = User::updateOrCreate(
            ['email' => $this->envValue('AIDPLUS_BROKER_MANAGER_EMAIL', 'broker.manager@aidplus.test')],
            [
                'name' => $this->envValue('AIDPLUS_BROKER_MANAGER_NAME', 'Broker Manager'),
                'second_name' => $this->envValue('AIDPLUS_BROKER_MANAGER_SECOND_NAME', 'Seeded'),
                'password' => Hash::make($this->requiredPassword('AIDPLUS_BROKER_MANAGER_PASSWORD', 'password')),
                'username' => $this->envValue('AIDPLUS_BROKER_MANAGER_USERNAME', 'brokermanager'),
                'phonenumber' => $this->envValue('AIDPLUS_BROKER_MANAGER_PHONE', '+256799000001'),
                'status' => '1',
                'type' => 'user',
                'user_type' => 'broker',
                'service_provider_id' => null,
                'broker_id' => $broker->id,
                'client_id' => null,
            ]
        );
        $brokerUser->roles()->sync([$brokerRole->id]);

        $client = Client::updateOrCreate(
            ['email' => $this->envValue('AIDPLUS_CLIENT_EMAIL', 'client.user@aidplus.test')],
            [
                'client_type' => $this->envValue('AIDPLUS_CLIENT_TYPE', 'individual'),
                'first_name' => $this->envValue('AIDPLUS_CLIENT_FIRST_NAME', 'Client'),
                'last_name' => $this->envValue('AIDPLUS_CLIENT_LAST_NAME', 'User'),
                'gender' => $this->envValue('AIDPLUS_CLIENT_GENDER', 'female'),
                'date_of_birth' => $this->envValue('AIDPLUS_CLIENT_DOB', '1990-05-15'),
                'phone' => $this->envValue('AIDPLUS_CLIENT_PHONE', '+256700300001'),
                'address' => $this->envValue('AIDPLUS_CLIENT_ADDRESS', '111 Client Street'),
                'district' => $this->envValue('AIDPLUS_CLIENT_DISTRICT', 'Central'),
                'city' => $this->envValue('AIDPLUS_CLIENT_CITY', 'Kampala'),
                'broker_id' => $broker->id,
                'status' => 'active',
                'notes' => 'Seeded portal client account.',
                'created_by' => $admin->id,
                'updated_by' => $admin->id,
            ]
        );

        $clientRole = $this->ensureScopedRole(
            module: 'client',
            title: $this->envValue('AIDPLUS_CLIENT_ROLE', 'Client Account Manager'),
            foreignKey: 'client_id',
            foreignId: $client->id,
            permissionSourceTitle: 'Client Manager',
            actor: $admin,
        );

        $clientUser = User::updateOrCreate(
            ['email' => $this->envValue('AIDPLUS_CLIENT_PORTAL_EMAIL', 'client.user@aidplus.test')],
            [
                'name' => $this->envValue('AIDPLUS_CLIENT_PORTAL_NAME', 'Client User'),
                'second_name' => $this->envValue('AIDPLUS_CLIENT_PORTAL_SECOND_NAME', 'Seeded'),
                'password' => Hash::make($this->requiredPassword('AIDPLUS_CLIENT_PORTAL_PASSWORD', 'password')),
                'username' => $this->envValue('AIDPLUS_CLIENT_PORTAL_USERNAME', 'clientuser'),
                'phonenumber' => $this->envValue('AIDPLUS_CLIENT_PORTAL_PHONE', '+256799000002'),
                'status' => '1',
                'type' => 'user',
                'user_type' => 'client',
                'service_provider_id' => null,
                'broker_id' => null,
                'client_id' => $client->id,
            ]
        );
        $clientUser->roles()->sync([$clientRole->id]);
    }

    protected function ensureScopedRole(string $module, string $title, string $foreignKey, int $foreignId, string $permissionSourceTitle, User $actor): Role
    {
        $role = Role::updateOrCreate(
            [
                'module' => $module,
                $foreignKey => $foreignId,
                'title' => $title,
            ],
            [
                'description' => 'Seeded '.$module.' portal role.',
                'created_by' => $actor->id,
                'updated_by' => $actor->id,
            ]
        );

        $permissionIds = Role::where('title', $permissionSourceTitle)
            ->where(function ($query) use ($module) {
                if ($module === 'service_provider') {
                    $query->where('module', 'service_provider')->orWhere('module', 'admin');
                } elseif ($module === 'broker') {
                    $query->where('module', 'broker')->orWhere('module', 'admin');
                } elseif ($module === 'client') {
                    $query->where('module', 'client')->orWhere('module', 'admin');
                } else {
                    $query->where('module', 'admin');
                }
            })
            ->first()?->permissions()
            ->pluck('permissions.id')
            ->all() ?? [];

        if ($permissionIds !== []) {
            $role->permissions()->sync($permissionIds);
        }

        return $role;
    }

    protected function envValue(string $key, string $default): string
    {
        return (string) env($key, $default);
    }

    protected function requiredPassword(string $key, string $default): string
    {
        $value = env($key);

        if (app()->environment('production') && blank($value)) {
            throw new RuntimeException($key.' must be set before seeding user accounts in production.');
        }

        return (string) ($value ?: $default);
    }
}
