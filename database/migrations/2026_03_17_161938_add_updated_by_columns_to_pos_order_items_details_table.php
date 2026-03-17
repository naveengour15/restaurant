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
        Schema::table('pos_order_items_details', function (Blueprint $table) {
            $table->unsignedBigInteger('updated_by_id')->nullable()->after('updated_at');
            $table->string('updated_by_name')->nullable()->after('updated_by_id');
            $table->integer('updated_by_role_id')->nullable()->after('updated_by_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pos_order_items_details', function (Blueprint $table) {
            $table->dropColumn([
                'updated_by_id',
                'updated_by_name',
                'updated_by_role_id'
            ]);
        });
    }
};
