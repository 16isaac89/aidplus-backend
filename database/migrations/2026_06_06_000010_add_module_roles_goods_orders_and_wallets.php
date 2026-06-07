<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            $table->string('module')->default('admin')->after('title');
            $table->unsignedBigInteger('service_provider_id')->nullable()->after('module');
            $table->unsignedBigInteger('broker_id')->nullable()->after('service_provider_id');
            $table->unsignedBigInteger('client_id')->nullable()->after('broker_id');
            $table->boolean('is_system')->default(false)->after('client_id');
            $table->text('description')->nullable()->after('is_system');
            $table->unsignedBigInteger('created_by')->nullable()->after('description');
            $table->unsignedBigInteger('updated_by')->nullable()->after('created_by');

            $table->foreign('service_provider_id')->references('id')->on('service_providers')->nullOnDelete();
            $table->foreign('broker_id')->references('id')->on('brokers')->nullOnDelete();
            $table->foreign('client_id')->references('id')->on('clients')->nullOnDelete();
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('updated_by')->references('id')->on('users')->nullOnDelete();

            $table->index('module');
            $table->index('service_provider_id');
            $table->index('broker_id');
            $table->index('client_id');
        });

        Schema::create('goods', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('name');
            $table->string('sku')->unique();
            $table->string('unit_of_measure')->default('unit');
            $table->decimal('unit_price', 15, 2)->default(0);
            $table->integer('current_stock')->default(0);
            $table->integer('reorder_level')->default(0);
            $table->string('status')->default('active');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('updated_by')->references('id')->on('users')->nullOnDelete();
            $table->index('status');
            $table->index('name');
        });

        Schema::create('good_stock_movements', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->unsignedBigInteger('good_id');
            $table->string('movement_type');
            $table->integer('quantity');
            $table->integer('quantity_before')->default(0);
            $table->integer('quantity_after')->default(0);
            $table->string('reference_type')->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->foreign('good_id')->references('id')->on('goods')->cascadeOnDelete();
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
            $table->index(['good_id', 'movement_type']);
            $table->index(['reference_type', 'reference_id']);
        });

        Schema::create('service_provider_wallets', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->unsignedBigInteger('service_provider_id')->unique();
            $table->decimal('balance', 15, 2)->default(0);
            $table->timestamps();

            $table->foreign('service_provider_id')->references('id')->on('service_providers')->cascadeOnDelete();
        });

        Schema::create('service_provider_orders', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('order_number')->unique();
            $table->unsignedBigInteger('service_provider_id');
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->string('status')->default('submitted');
            $table->text('notes')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('fulfilled_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->unsignedBigInteger('ordered_by')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->unsignedBigInteger('fulfilled_by')->nullable();
            $table->unsignedBigInteger('cancelled_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('service_provider_id')->references('id')->on('service_providers')->cascadeOnDelete();
            $table->foreign('ordered_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('approved_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('fulfilled_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('cancelled_by')->references('id')->on('users')->nullOnDelete();
            $table->index(['service_provider_id', 'status']);
            $table->index('submitted_at');
        });

        Schema::create('service_provider_order_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('service_provider_order_id');
            $table->unsignedBigInteger('good_id');
            $table->integer('quantity');
            $table->decimal('unit_price', 15, 2);
            $table->decimal('line_total', 15, 2);
            $table->timestamps();

            $table->foreign('service_provider_order_id')->references('id')->on('service_provider_orders')->cascadeOnDelete();
            $table->foreign('good_id')->references('id')->on('goods')->restrictOnDelete();
        });

        Schema::create('service_provider_wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->unsignedBigInteger('service_provider_wallet_id');
            $table->unsignedBigInteger('service_provider_id');
            $table->unsignedBigInteger('claim_id')->nullable();
            $table->unsignedBigInteger('service_provider_order_id')->nullable();
            $table->string('type');
            $table->decimal('amount', 15, 2);
            $table->decimal('balance_before', 15, 2)->default(0);
            $table->decimal('balance_after', 15, 2)->default(0);
            $table->string('reference')->nullable();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->foreign('service_provider_wallet_id')->references('id')->on('service_provider_wallets')->cascadeOnDelete();
            $table->foreign('service_provider_id')->references('id')->on('service_providers')->cascadeOnDelete();
            $table->foreign('claim_id')->references('id')->on('claims')->nullOnDelete();
            $table->foreign('service_provider_order_id')->references('id')->on('service_provider_orders')->nullOnDelete();
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();

            $table->index(['service_provider_id', 'type']);
            $table->index('claim_id');
            $table->index('service_provider_order_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_provider_wallet_transactions');
        Schema::dropIfExists('service_provider_order_items');
        Schema::dropIfExists('service_provider_orders');
        Schema::dropIfExists('service_provider_wallets');
        Schema::dropIfExists('good_stock_movements');
        Schema::dropIfExists('goods');

        Schema::table('roles', function (Blueprint $table) {
            $table->dropForeign(['service_provider_id']);
            $table->dropForeign(['broker_id']);
            $table->dropForeign(['client_id']);
            $table->dropForeign(['created_by']);
            $table->dropForeign(['updated_by']);
            $table->dropIndex(['module']);
            $table->dropIndex(['service_provider_id']);
            $table->dropIndex(['broker_id']);
            $table->dropIndex(['client_id']);
            $table->dropColumn([
                'module',
                'service_provider_id',
                'broker_id',
                'client_id',
                'is_system',
                'description',
                'created_by',
                'updated_by',
            ]);
        });
    }
};
