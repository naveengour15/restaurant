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
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
                // Add parent_id (self-referencing foreign key)
            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('tenants')
                ->nullOnDelete();
 
            $table->foreignId('user_id');
            $table->string('name');
            $table->string('slug')->unique()->nullable();
            $table->string('domain')->unique()->nullable();;
            $table->string('sub_domain')->unique()->nullable();;
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('logo')->nullable();
            $table->string('pan_number', 100)->nullable();
            $table->string('gstin')->nullable(); // Changed to string to store proper GSTIN format
            $table->boolean('is_gst')->default(false);
            $table->string('address')->nullable();
            $table->string('address1')->nullable();
            $table->string('landmark')->nullable();
            $table->string('pincode')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('website')->nullable();
            $table->string('qr_code', 500)->nullable();
            $table->json('css_theme')->nullable();
            $table->string('theme')->default('webapp');
            $table->string('qr_theme')->default('qrmenu');
            $table->string('website_color_theme')->nullable();
            $table->string('menu_theme')->nullable();
            $table->string('favicon')->nullable();
            $table->string('dark_logo')->nullable();
            $table->string('seo_title')->nullable()->default(null);
            $table->text('seo_description')->nullable()->default(null);
            $table->text('seo_keywords')->nullable()->default(null);
                  
            $table->enum('status',['active','inactive'])->default('inactive');
            $table->string('system_type')->nullable();
            $table->enum('online_status', ['online','offline'])->default('offline');
            $table->enum('store_status', ['active', 'inactive'])->default('inactive');
            $table->enum('payment_option',['active','inactive'])->default('inactive');

            $table->time('open_time')->nullable();
            $table->time('close_time')->nullable();
            $table->enum('off_day', ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'])->nullable();

            $table->integer('updated_by_id')->nullable();
            $table->string('updated_by_name')->nullable();
            $table->string('updated_by_role')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
