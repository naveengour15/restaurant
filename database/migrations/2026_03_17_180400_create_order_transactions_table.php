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
        Schema::create('order_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->unsignedBigInteger('order_id');
            $table->string('payment_method')->nullable(); // cash, card, upi
            $table->string('payment_status')->default('pending'); // pending, paid, failed
            $table->decimal('discount', 10, 2)->default(0);
            $table->string('coupon_code')->nullable();
            $table->decimal('pay_amount', 10, 2)->default(0);
            $table->decimal('tips_amount', 10, 2)->default(0);
            $table->timestamp('paid_at')->nullable();
            $table->string('reference_id')->nullable(); // txn id from gateway
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('updated_by_id')->nullable();
            $table->string('updated_by_name')->nullable();
            $table->unsignedBigInteger('updated_by_role_id')->nullable();
            $table->json('meta')->nullable(); // extra data
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_transactions');
    }
};
