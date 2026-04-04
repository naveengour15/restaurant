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
       Schema::create('cr_tables', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->string('table_name');
             $table->integer('occupancy_minutes')->nullable()->after('no_of_guests');
            $table->integer('floor_id')->nullable();
            $table->integer('table_capacity')->nullable();
            $table->integer('no_of_guests')->nullable();
            $table->string('qrcode')->nullable();
            $table->enum('status', ['Available','Booked'])->default('Available');
            $table->timestamps();
            $table->softDeletes();
            $table->unsignedBigInteger('updated_by_id')->nullable();
            $table->string('updated_by_name')->nullable();
            $table->integer('updated_by_role_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cr_tables');
    }
};
