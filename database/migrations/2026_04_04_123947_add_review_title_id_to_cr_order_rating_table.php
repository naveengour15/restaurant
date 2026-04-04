<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cr_order_rating', function (Blueprint $table) {

            // 🔹 tenant_id ke baad column add
            if (!Schema::hasColumn('cr_order_rating', 'review_title_id')) {
                $table->unsignedBigInteger('review_title_id')
                      ->nullable()
                      ->after('tenant_id');
            }

        });
    }

    public function down(): void
    {
        Schema::table('cr_order_rating', function (Blueprint $table) {

            // 🔻 column remove safely
            if (Schema::hasColumn('cr_order_rating', 'review_title_id')) {
                $table->dropColumn('review_title_id');
            }

        });
    }
};