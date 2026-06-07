<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'Aidplus Admin',
                'second_name' => 'System',
                'email' => 'admin@aidplus.test',
                'password' => Hash::make('password'),
                'remember_token' => null,
                'username' => 'aidplus-admin',
                'phonenumber' => '+256700000001',
                'status' => '1',
                'type' => 'admin',
                'user_type' => 'admin',
            ]
        );

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("SELECT setval(pg_get_serial_sequence('users', 'id'), COALESCE(MAX(id), 1), MAX(id) IS NOT NULL) FROM users");
        }
    }
}
