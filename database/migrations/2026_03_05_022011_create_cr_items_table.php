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
        Schema::create('cr_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable();  
            $table->string('item_name');
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->decimal('offer_price', 10, 2)->default(0);
            $table->integer('cooking_time')->nullable();
            $table->enum('food_type', ['Veg', 'Non-Veg','Jain'])->default('Veg');
            $table->unsignedBigInteger('category_id');  
            $table->unsignedBigInteger('sub_category_id')
                  ->nullable();
            $table->unsignedBigInteger('tax_id')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->enum('chief_special', ['active', 'inactive'])->default('inactive');
            $table->enum('today_special', ['active', 'inactive'])->default('inactive');
            $table->enum('upcomeing', ['active', 'inactive'])->default('inactive');
            $table->unsignedBigInteger('home_section')->default(0);
            
             $table->timestamps();
            $table->softDeletes();
            $table->integer('updated_by_id')->nullable();
            $table->string('updated_by_name')->nullable();
            $table->integer('updated_by_role_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cr_items');
    }
};
