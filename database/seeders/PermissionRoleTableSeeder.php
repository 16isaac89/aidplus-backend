<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PermissionRoleTableSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = Permission::all()->keyBy('title');

        $map = [
            1 => $permissions->pluck('id')->all(),
            2 => $permissions->filter(fn ($permission) => in_array($permission->title, [
                'user_access',
                'user_show',
                'role_access',
                'role_show',
                'service_provider_access',
                'service_provider_show',
                'broker_access',
                'broker_show',
                'client_access',
                'client_show',
                'claim_access',
                'claim_show',
                'claims_dashboard_access',
                'goods_access',
                'goods_show',
                'goods_orders_access',
                'service_provider_wallet_access',
                'insurance_category_access',
                'insurance_service_access',
                'zone_access',
                'area_access',
            ], true))->pluck('id')->all(),
            3 => $permissions->filter(fn ($permission) => str_starts_with($permission->title, 'service_provider_') || str_starts_with($permission->title, 'claim_') || str_starts_with($permission->title, 'client_') || in_array($permission->title, ['manage_service_provider_users', 'manage_service_provider_roles', 'service_provider_dashboard_access', 'claims_dashboard_access', 'goods_order_access', 'goods_order_create', 'service_provider_wallet_access'], true))->pluck('id')->all(),
            4 => $permissions->filter(fn ($permission) => str_starts_with($permission->title, 'broker_') || str_starts_with($permission->title, 'claim_') || str_starts_with($permission->title, 'client_') || in_array($permission->title, ['manage_broker_users', 'manage_broker_roles', 'broker_dashboard_access', 'claims_dashboard_access'], true))->pluck('id')->all(),
            5 => $permissions->filter(fn ($permission) => str_starts_with($permission->title, 'claim_') || str_starts_with($permission->title, 'service_provider_') || str_starts_with($permission->title, 'client_') || str_starts_with($permission->title, 'broker_') || str_starts_with($permission->title, 'goods_') || str_starts_with($permission->title, 'service_provider_wallet_') || str_starts_with($permission->title, 'insurance_') || str_starts_with($permission->title, 'zone_') || str_starts_with($permission->title, 'area_') || in_array($permission->title, ['claims_dashboard_access', 'goods_orders_access', 'goods_orders_manage'], true))->pluck('id')->all(),
            6 => $permissions->filter(fn ($permission) => str_starts_with($permission->title, 'client_') || str_starts_with($permission->title, 'claim_') || in_array($permission->title, ['manage_client_users', 'manage_client_roles', 'client_dashboard_access'], true))->pluck('id')->all(),
        ];

        foreach ($map as $roleId => $permissionIds) {
            Role::findOrFail($roleId)->permissions()->sync($permissionIds);
        }
    }
}
