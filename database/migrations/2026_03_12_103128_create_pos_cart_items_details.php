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
        Schema::create('pos_cart_items_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cart_id');
            $table->unsignedBigInteger('item_id')->nullable();
            $table->string('item_name')->nullable();
            $table->integer('item_qty')->default(1);
            $table->decimal('item_price',10,2)->default(0);
            $table->decimal('item_offer_price',10,2)->nullable();
            $table->unsignedBigInteger('variation_id')->nullable();
            $table->string('variation_name')->nullable();
            $table->integer('variation_qty')->nullable();
            $table->decimal('variation_price',10,2)->nullable();
            $table->decimal('variation_offer_price',10,2)->nullable();

            $table->unsignedBigInteger('item_addon_id')->nullable();
            $table->string('item_addon_name')->nullable();
            $table->integer('item_addon_qty')->nullable();
            $table->decimal('item_addon_price',10,2)->nullable();
            $table->decimal('item_addon_offer_price',10,2)->nullable();
            $table->decimal('total',10,2)->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pos_cart_items_details');
    }
};
