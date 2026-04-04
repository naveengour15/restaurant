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
        Schema::create('cr_order_rating', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id');            
            $table->string('order_id')->nullable();
           
            $table->unsignedBigInteger('customer_id')->nullable();

            $table->tinyInteger('rating')->comment('1 to 5');
            $table->text('review')->nullable();

            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->unsignedBigInteger('updated_by_id')->nullable();
            $table->string('updated_by_name')->nullable();
            $table->integer('updated_by_role_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cr_order_rating');
    }
};
