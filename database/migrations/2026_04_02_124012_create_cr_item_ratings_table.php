<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCrItemRatingsTable extends Migration
{
    public function up()
    {
        Schema::create('cr_item_ratings', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('tenant_id');
            $table->unsignedBigInteger('order_id')->nullable();
            $table->unsignedBigInteger('order_rating_id')->nullable();
            $table->unsignedBigInteger('item_id');

            $table->tinyInteger('rating')->comment('1 to 5');
            $table->text('review')->nullable();

            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->unsignedBigInteger('updated_by_id')->nullable();
            $table->string('updated_by_name')->nullable();
            $table->integer('updated_by_role_id')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Foreign Keys
            $table->foreign('item_id')->references('id')->on('cr_items')->onDelete('cascade');
            $table->foreign('order_rating_id')->references('id')->on('cr_order_rating')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('cr_item_ratings');
    }
}
