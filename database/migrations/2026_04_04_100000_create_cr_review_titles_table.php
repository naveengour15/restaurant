<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCrReviewTitlesTable extends Migration
{
    public function up()
    {
        Schema::create('cr_review_titles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->string('title')->nullable();        
            $table->enum('type', ['text', 'star'])->nullable()->comment('review type');
            $table->enum('status', ['active', 'inactive'])->default('active');
             $table->unsignedBigInteger('updated_by_id')->nullable();
            $table->string('updated_by_name')->nullable();
            $table->unsignedBigInteger('updated_by_role_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cr_review_titles');
    }
}
