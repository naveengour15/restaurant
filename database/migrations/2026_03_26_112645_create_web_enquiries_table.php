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
        Schema::create('web_enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name',255)->nullable();
            $table->string('restaurant_name')->nullable();
            $table->string('phone')->required();
            $table->string('otp')->nullable();
            $table->string('otp_verify')->nullable();
            $table->integer('current_step')->default(0);
            $table->string('restaurant_type')->nullable();
            $table->string('city')->nullable();
            $table->text('address')->nullable();
            $table->string('state')->nullable();
            $table->string('pincode', 6)->nullable();
            $table->string('gstin')->nullable();
            $table->string('pan_number', 20)->nullable();
            $table->string('logo')->nullable(); 
            $table->string('payment_qr')->nullable();
            $table->string('restaurant_photo')->nullable();
            $table->string('owner_photo')->nullable();        
            $table->string('google_email')->nullable();
            $table->string('instagram_id')->nullable();
            $table->string('twitter_id')->nullable();
            $table->string('youtube_id')->nullable();    
            $table->string('facebook_id')->nullable();      
            $table->string('website_color_theme')->nullable();  
            $table->string('website_theme_name')->nullable();
            $table->string('domain')->nullable();           
            $table->enum('inquiry_status', ['pending', 'completed'])->default('pending'); // Fixed spelling
             $table->string('system_type')->nullable();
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
        Schema::dropIfExists('web_enquiries');
    }
};

