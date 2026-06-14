<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionsTableSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            1 => 'user_management_access',
            2 => 'permission_create',
            3 => 'permission_edit',
            4 => 'permission_show',
            5 => 'permission_delete',
            6 => 'permission_access',
            7 => 'role_create',
            8 => 'role_edit',
            9 => 'role_show',
            10 => 'role_delete',
            11 => 'role_access',
            12 => 'user_create',
            13 => 'user_edit',
            14 => 'user_show',
            15 => 'user_delete',
            16 => 'user_access',
            17 => 'audit_log_show',
            18 => 'audit_log_access',
            19 => 'member_create',
            20 => 'member_edit',
            21 => 'member_show',
            22 => 'member_delete',
            23 => 'member_access',
            24 => 'profile_password_edit',
            25 => 'service_provider_create',
            26 => 'service_provider_edit',
            27 => 'service_provider_show',
            28 => 'service_provider_delete',
            29 => 'service_provider_access',
            30 => 'service_provider_dashboard_access',
            31 => 'manage_service_provider_users',
            32 => 'broker_create',
            33 => 'broker_edit',
            34 => 'broker_show',
            35 => 'broker_delete',
            36 => 'broker_access',
            37 => 'broker_dashboard_access',
            38 => 'manage_broker_users',
            39 => 'client_create',
            40 => 'client_edit',
            41 => 'client_show',
            42 => 'client_delete',
            43 => 'client_access',
            44 => 'client_dashboard_access',
            45 => 'claim_create',
            46 => 'claim_edit',
            47 => 'claim_show',
            48 => 'claim_delete',
            49 => 'claim_access',
            50 => 'claim_submit',
            51 => 'claim_review',
            52 => 'claim_approve',
            53 => 'claim_reject',
            54 => 'claim_mark_paid',
            55 => 'claim_upload_attachment',
            56 => 'claim_delete_attachment',
            57 => 'claims_dashboard_access',
            58 => 'manage_service_provider_roles',
            59 => 'manage_broker_roles',
            60 => 'manage_client_roles',
            61 => 'manage_client_users',
            62 => 'goods_access',
            63 => 'goods_create',
            64 => 'goods_edit',
            65 => 'goods_show',
            66 => 'goods_delete',
            67 => 'goods_adjust_stock',
            68 => 'goods_orders_access',
            69 => 'goods_orders_manage',
            70 => 'goods_order_access',
            71 => 'goods_order_create',
            72 => 'service_provider_wallet_access',
            73 => 'service_provider_wallet_adjust',
            74 => 'insurance_category_access',
            75 => 'insurance_category_create',
            76 => 'insurance_category_edit',
            77 => 'insurance_category_delete',
            78 => 'insurance_service_access',
            79 => 'insurance_service_create',
            80 => 'insurance_service_edit',
            81 => 'insurance_service_delete',
            82 => 'zone_access',
            83 => 'zone_create',
            84 => 'zone_edit',
            85 => 'zone_delete',
            86 => 'area_access',
            87 => 'area_create',
            88 => 'area_edit',
            89 => 'area_delete',
        ];

        foreach ($permissions as $id => $title) {
            Permission::updateOrCreate(['id' => $id], ['title' => $title]);
        }

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("SELECT setval(pg_get_serial_sequence('permissions', 'id'), COALESCE(MAX(id), 1), MAX(id) IS NOT NULL) FROM permissions");
        }
    }
}
