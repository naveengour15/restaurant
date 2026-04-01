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
        Schema::create('cr_inventory_stock', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->unsignedBigInteger('purchase_id')->nullable();
            $table->date('date');
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->unsignedBigInteger('item_id')->nullable();
            $table->integer('quantity')->nullable();
            $table->unsignedBigInteger('unit_id')->nullable();

            $table->decimal('price', 10, 2)->nullable();
            $table->decimal('total_cost', 12, 2)->nullable(); // auto (qty * price)

            $table->integer('quantity_used')->nullable();
            $table->unsignedBigInteger('used_unit_id')->nullable();
            $table->enum('used_for', ['recipe', 'wastage', 'other'])->nullable();
            
            $table->enum('status', ['in', 'out'])->default('in'); 
          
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
        Schema::dropIfExists('cr_inventory_stock');
    }
};
