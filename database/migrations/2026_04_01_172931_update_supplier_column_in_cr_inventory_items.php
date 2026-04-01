<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cr_inventory_items', function (Blueprint $table) {
            // Remove old column
            $table->dropColumn('supplier_name');

            // Add new column
            $table->unsignedBigInteger('supplier_id')->nullable()->after('current_stock');

        });
    }

    public function down(): void
    {
        Schema::table('cr_inventory_items', function (Blueprint $table) {
            
            // Remove supplier_id
            $table->dropColumn('supplier_id');

            // Add back supplier_name
            $table->string('supplier_name')->nullable();
        });
    }
};
