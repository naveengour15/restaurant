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
        Schema::table('cr_tables', function (Blueprint $table) {
        $table->string('qrcode')->nullable()->after('no_of_guests');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cr_tables', function (Blueprint $table) {
            $table->dropColumn('qrcode');
        });
    }
};
