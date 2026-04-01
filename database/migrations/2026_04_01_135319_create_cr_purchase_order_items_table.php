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
        Schema::create('cr_purchase_order_items', function (Blueprint $table) {
              $table->id();

            $table->unsignedBigInteger('purchase_order_id');
            $table->unsignedBigInteger('item_id');

            $table->decimal('price', 10, 2);
            $table->integer('quantity');
            $table->integer('unit_id')->nullable();
            $table->decimal('total_price', 12, 2);
            
            // Foreign Keys
            $table->foreign('purchase_order_id')
                  ->references('id')->on('cr_purchase_orders')
                  ->onDelete('cascade');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->unsignedBigInteger('updated_by_id')->nullable();
            $table->string('updated_by_name')->nullable();
            $table->integer('updated_by_role_id')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // $table->foreign('item_id')->references('id')->on('items');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cr_purchase_order_items');
    }
};
