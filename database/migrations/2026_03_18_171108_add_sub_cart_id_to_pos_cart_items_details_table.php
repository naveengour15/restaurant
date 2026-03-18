<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pos_cart_items_details', function (Blueprint $table) {
            $table->unsignedBigInteger('sub_cart_id')
                  ->nullable()
                  ->after('cart_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pos_cart_items_details', function (Blueprint $table) {
            $table->dropColumn('sub_cart_id');
        });
    }
};
