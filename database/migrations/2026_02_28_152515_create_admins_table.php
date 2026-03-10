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
        Schema::create('admins', function (Blueprint $table) {
           
            $table->id();
            $table->string('username')->unique();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->enum('user_type', ['superadmin','admin', 'manager'])->default('superadmin');

            $table->unsignedBigInteger('country_id')->nullable();
            $table->unsignedBigInteger('state_id')->nullable(); // keeping as provided
            $table->unsignedBigInteger('city_id')->nullable();
            $table->unsignedBigInteger('parent_id')->nullable();

            $table->unsignedBigInteger('nds_id')->nullable();
            $table->unsignedBigInteger('sds_id')->nullable();
            $table->unsignedBigInteger('dsb_id')->nullable();
            $table->unsignedBigInteger('rtl_id')->nullable();

            $table->text('address')->nullable();
            $table->string('company_name')->nullable();
            $table->string('gstin')->nullable();

            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
