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
        Schema::create('cr_customers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable();

            $table->string('name')->nullable();
            $table->string('email')->nullable()->unique();
            $table->string('mobile_number')->nullable()->unique();
            $table->json('image')->nullable();
            $table->integer('otp')->nullable();
            $table->date('dob')->nullable();

            $table->enum('gender', ['Male','Female'])->nullable();
            $table->text('address')->nullable();

            // Location fields
            $table->unsignedBigInteger('country_id')->nullable();
            $table->unsignedBigInteger('state_id')->nullable();
            $table->unsignedBigInteger('city_id')->nullable();

            $table->enum('status', ['Active', 'InActive'])->default('Active');
            $table->unsignedBigInteger('updated_by_id')->nullable();
            $table->string('updated_by_name')->nullable();
            $table->unsignedBigInteger('updated_by_role_id')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cr_customers');
    }
};
