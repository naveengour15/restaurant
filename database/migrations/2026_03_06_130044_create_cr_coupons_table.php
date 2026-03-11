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
        Schema::create('cr_coupons', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->string('coupon_code');
            $table->unsignedBigInteger('category_id')->nullable();
            $table->string('discount_type'); // percentage or fixed
            $table->decimal('discount_amount', 10, 2);
            $table->date('start_date');
            $table->date('expiry_date');
            $table->enum('status', ['Active', 'InActive','Expired'])->default('Active');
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
        Schema::dropIfExists('cr_coupons');
    }
};
