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
        Schema::create('cr_inventory_stock_outs', function (Blueprint $table) {
            $table->id();            
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->date('date');
            $table->string('item_name');
            $table->integer('quantity_used');
            $table->enum('used_for', ['recipe', 'wastage', 'other'])->default('recipe');
            $table->enum('status', ['active', 'inactive'])->default('active')->index();            
            $table->integer('updated_by_id')->nullable();
            $table->string('updated_by_name')->nullable();
            $table->string('updated_by_role_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cr_inventory_stock_outs');
    }
};
