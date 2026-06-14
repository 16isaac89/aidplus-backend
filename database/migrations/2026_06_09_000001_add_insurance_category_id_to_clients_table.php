<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table): void {
            if (! Schema::hasColumn('clients', 'insurance_category_id')) {
                $table->unsignedBigInteger('insurance_category_id')->nullable()->after('address');
                $table->foreign('insurance_category_id')->references('id')->on('insurance_categories')->nullOnDelete();
                $table->index(['insurance_category_id', 'status']);
            }
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table): void {
            if (Schema::hasColumn('clients', 'insurance_category_id')) {
                $table->dropForeign(['insurance_category_id']);
                $table->dropIndex(['insurance_category_id', 'status']);
                $table->dropColumn('insurance_category_id');
            }
        });
    }
};
