<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("
            ALTER TABLE billings 
            MODIFY plan_for ENUM('menu','pos-normal','pos') NOT NULL
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         DB::statement("
            ALTER TABLE billings 
            MODIFY plan_for ENUM('website','video') NOT NULL
        ");
    }
};
