<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->unsignedBigInteger('zone_id')->nullable()->after('address');
            $table->unsignedBigInteger('area_id')->nullable()->after('zone_id');

            $table->foreign('zone_id')->references('id')->on('zones')->nullOnDelete();
            $table->foreign('area_id')->references('id')->on('areas')->nullOnDelete();
            $table->index('zone_id');
            $table->index('area_id');
        });

        Schema::table('service_providers', function (Blueprint $table) {
            $table->string('license_issuing_authority')->nullable()->after('registration_number');
            $table->text('practicing_license_path')->nullable()->after('license_issuing_authority');
            $table->string('practicing_license_original_name')->nullable()->after('practicing_license_path');
            $table->json('owner_qualifications')->nullable()->after('practicing_license_original_name');
        });
    }

    public function down(): void
    {
        Schema::table('service_providers', function (Blueprint $table) {
            $table->dropColumn([
                'license_issuing_authority',
                'practicing_license_path',
                'practicing_license_original_name',
                'owner_qualifications',
            ]);
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->dropForeign(['zone_id']);
            $table->dropForeign(['area_id']);
            $table->dropIndex(['zone_id']);
            $table->dropIndex(['area_id']);
            $table->dropColumn(['zone_id', 'area_id']);
        });
    }
};
