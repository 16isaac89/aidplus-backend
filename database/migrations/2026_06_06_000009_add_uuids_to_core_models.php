<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    private array $tables = [
        'users',
        'roles',
        'permissions',
        'service_providers',
        'brokers',
        'clients',
        'claims',
        'claim_attachments',
        'claim_status_histories',
        'members',
        'audit_logs',
    ];

    public function up(): void
    {
        foreach ($this->tables as $table) {
            if (! Schema::hasColumn($table, 'uuid')) {
                Schema::table($table, function (Blueprint $blueprint): void {
                    $blueprint->uuid('uuid')->nullable()->after('id');
                });
            }
        }

        foreach ($this->tables as $table) {
            DB::table($table)
                ->whereNull('uuid')
                ->orderBy('id')
                ->get(['id'])
                ->each(function (object $row) use ($table): void {
                    DB::table($table)
                        ->where('id', $row->id)
                        ->update(['uuid' => (string) Str::uuid()]);
                });
        }

        foreach ($this->tables as $table) {
            Schema::table($table, function (Blueprint $blueprint) use ($table): void {
                $blueprint->unique('uuid', $table.'_uuid_unique');
            });
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $table) {
            if (Schema::hasColumn($table, 'uuid')) {
                Schema::table($table, function (Blueprint $blueprint) use ($table): void {
                    $blueprint->dropUnique($table.'_uuid_unique');
                    $blueprint->dropColumn('uuid');
                });
            }
        }
    }
};
