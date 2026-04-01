<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();

            // 🔹 Tenant + Table Info
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->unsignedBigInteger('pos_cart_id')->nullable();
            $table->unsignedBigInteger('pos_sub_cart_id')->nullable();
            $table->unsignedBigInteger('order_id')->nullable();
            $table->unsignedBigInteger('table_id')->nullable();
            $table->string('table_name')->nullable(); // ex: Table 5

            // 🔹 Sender Info
            $table->unsignedBigInteger('sender_id')->nullable();
            $table->string('sender_type')->nullable(); // pos, user, kitchen
            $table->string('sender_mobile')->nullable();
            $table->string('sender_email')->nullable();

            // 🔹 Receiver Info
            $table->unsignedBigInteger('receiver_id')->nullable();
            $table->string('receiver_type')->nullable(); // pos, user, kitchen
            $table->string('receiver_mobile')->nullable();
            $table->string('receiver_email')->nullable();

            // 🔹 Notification Content
            $table->string('notification_type')->nullable(); // order_send, order_ready
            $table->string('title')->nullable();
            $table->text('body')->nullable();

            // 🔹 Extra Data (JSON)
            $table->json('data')->nullable();

            // 🔹 Action
            $table->string('type')->nullable();
         

            // 🔹 Send Type
            $table->string('send_type')->nullable(); 
            // app, sms, email, whatsapp

            // 🔹 Status
            $table->string('status')->default('pending'); 
            // pending, sent, delivered, failed

            // 🔹 Read Status
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();

            $table->timestamps();

            
        });
    }

    public function down()
    {
        Schema::dropIfExists('notifications');
    }
};