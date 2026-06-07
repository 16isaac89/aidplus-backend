<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'client_id')) {
                $table->unsignedBigInteger('client_id')->nullable()->after('broker_id');
                $table->foreign('client_id')->references('id')->on('clients')->nullOnDelete();
            }

            $table->index('user_type');
            $table->index('service_provider_id');
            $table->index('broker_id');
            $table->index('client_id');
            $table->index('email');
            $table->index('phonenumber');
        });

        Schema::table('service_providers', function (Blueprint $table) {
            $table->index('status');
            $table->index('email');
            $table->index('phone');
        });

        Schema::table('brokers', function (Blueprint $table) {
            $table->index('status');
            $table->index('email');
            $table->index('phone');
            $table->index('national_id');
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->index('status');
            $table->index('email');
            $table->index('phone');
            $table->index('broker_id');
        });

        Schema::table('claims', function (Blueprint $table) {
            $table->index('status');
            $table->index('service_provider_id');
            $table->index('client_id');
            $table->index('broker_id');
            $table->index('service_date');
            $table->index('claim_date');
        });
    }

    public function down(): void
    {
        Schema::table('claims', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['service_provider_id']);
            $table->dropIndex(['client_id']);
            $table->dropIndex(['broker_id']);
            $table->dropIndex(['service_date']);
            $table->dropIndex(['claim_date']);
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['email']);
            $table->dropIndex(['phone']);
            $table->dropIndex(['broker_id']);
        });

        Schema::table('brokers', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['email']);
            $table->dropIndex(['phone']);
            $table->dropIndex(['national_id']);
        });

        Schema::table('service_providers', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['email']);
            $table->dropIndex(['phone']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['user_type']);
            $table->dropIndex(['service_provider_id']);
            $table->dropIndex(['broker_id']);
            $table->dropIndex(['client_id']);
            $table->dropIndex(['email']);
            $table->dropIndex(['phonenumber']);

            if (Schema::hasColumn('users', 'client_id')) {
                $table->dropForeign(['client_id']);
                $table->dropColumn('client_id');
            }
        });
    }
};
