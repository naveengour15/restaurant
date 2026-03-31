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
         Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->string('pannel');
            $table->string('name');
            $table->string('slug');
            $table->enum('status', ['active', 'inactive'])->default('active')->index();            
            $table->integer('updated_by_id')->nullable();
            $table->string('updated_by_name')->nullable();
            $table->string('updated_by_role')->nullable();          
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
