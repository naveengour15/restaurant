<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cr_items', function (Blueprint $table) {
            $table->time('cooking_time')->nullable()->after('offer_price');
        });
    }

    public function down(): void
    {
        Schema::table('cr_items', function (Blueprint $table) {
            $table->dropColumn('cooking_time');
        });
    }

    
};
