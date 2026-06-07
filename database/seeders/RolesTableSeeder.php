<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesTableSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            1 => ['title' => 'Admin', 'module' => 'admin'],
            2 => ['title' => 'Internal User', 'module' => 'admin'],
            3 => ['title' => 'Service Provider Manager', 'module' => 'service_provider'],
            4 => ['title' => 'Broker Manager', 'module' => 'broker'],
            5 => ['title' => 'Claims Officer', 'module' => 'admin'],
            6 => ['title' => 'Client Manager', 'module' => 'client'],
        ];

        foreach ($roles as $id => $payload) {
            Role::updateOrCreate(['id' => $id], $payload + ['is_system' => true]);
        }

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("SELECT setval(pg_get_serial_sequence('roles', 'id'), COALESCE(MAX(id), 1), MAX(id) IS NOT NULL) FROM roles");
        }
    }
}
