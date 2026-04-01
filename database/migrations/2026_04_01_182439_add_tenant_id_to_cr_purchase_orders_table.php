<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
        
        public function up(): void
    {
        // Purchase Orders Table
        Schema::table('cr_purchase_orders', function (Blueprint $table) {
            $table->unsignedBigInteger('tenant_id')->after('id');

        });

        // Purchase Order Items Table
        Schema::table('cr_purchase_order_items', function (Blueprint $table) {
            $table->unsignedBigInteger('tenant_id')->after('id');
        
        });
    }

        public function down(): void
    {
        Schema::table('cr_purchase_orders', function (Blueprint $table) {
            $table->dropColumn('tenant_id');
        });

        Schema::table('cr_purchase_order_items', function (Blueprint $table) {
            $table->dropColumn('tenant_id');
        });
    }
    
};
