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
        if (!Schema::hasTable('cr_staffs')) {

            Schema::create('cr_staffs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('role_id')->nullable();
                $table->unsignedBigInteger('tenant_id')->nullable();

                $table->string('first_name')->nullable();
                $table->string('last_name')->nullable();
                $table->string('email')->nullable();
                $table->string('mobile_number')->nullable();

                $table->json('image')->nullable();
                $table->date('dob')->nullable();

                $table->enum('gender', ['Male','Female'])->nullable();
                $table->text('address')->nullable();

                $table->enum('status', ['Active', 'InActive'])->default('Active');

                $table->unsignedBigInteger('updated_by_id')->nullable();
                $table->string('updated_by_name')->nullable();
                $table->unsignedBigInteger('updated_by_role_id')->nullable();

                $table->timestamps();
                $table->softDeletes();
            });

        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cr_staffs');
    }
};
