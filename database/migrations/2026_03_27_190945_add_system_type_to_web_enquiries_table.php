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
        Schema::table('web_enquiries', function (Blueprint $table) {
            $table->string('system_type')->nullable()->after('inquiry_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('web_enquiries', function (Blueprint $table) {
            $table->dropColumn('system_type');
        });
    }
};
