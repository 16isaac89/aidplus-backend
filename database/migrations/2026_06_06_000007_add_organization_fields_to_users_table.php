<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOrganizationFieldsToUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('service_provider_id')->nullable()->after('type');
            $table->unsignedBigInteger('broker_id')->nullable()->after('service_provider_id');
            $table->string('user_type')->default('admin')->after('broker_id');

            $table->foreign('service_provider_id')->references('id')->on('service_providers')->nullOnDelete();
            $table->foreign('broker_id')->references('id')->on('brokers')->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['service_provider_id']);
            $table->dropForeign(['broker_id']);
            $table->dropColumn(['service_provider_id', 'broker_id', 'user_type']);
        });
    }
}
