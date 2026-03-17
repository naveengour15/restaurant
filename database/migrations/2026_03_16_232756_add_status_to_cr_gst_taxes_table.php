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
        Schema::table('cr_gst_taxes', function (Blueprint $table) {
            $table->string('status')->default('Active')->after('updated_by_role_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cr_gst_taxes', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
