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
        if (!Schema::hasTable('pos_cart_items_details')) {
            return;
        }

        $hasCartKey = Schema::hasColumn('pos_cart_items_details', 'cart_key');
        $hasItemImage = Schema::hasColumn('pos_cart_items_details', 'item_image');
        $hasAddons = Schema::hasColumn('pos_cart_items_details', 'addons');

        Schema::table('pos_cart_items_details', function (Blueprint $table) use ($hasCartKey, $hasItemImage, $hasAddons) {
            if (!$hasCartKey) {
                $table->string('cart_key')->nullable()->after('cart_id');
            }
            if (!$hasItemImage) {
                $table->string('item_image')->nullable()->after('item_name');
            }
            if (!$hasAddons) {
                $table->json('addons')->nullable()->after('variation_offer_price');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('pos_cart_items_details')) {
            return;
        }

        $hasCartKey = Schema::hasColumn('pos_cart_items_details', 'cart_key');
        $hasItemImage = Schema::hasColumn('pos_cart_items_details', 'item_image');
        $hasAddons = Schema::hasColumn('pos_cart_items_details', 'addons');

        Schema::table('pos_cart_items_details', function (Blueprint $table) use ($hasCartKey, $hasItemImage, $hasAddons) {
            if ($hasAddons) {
                $table->dropColumn('addons');
            }
            if ($hasItemImage) {
                $table->dropColumn('item_image');
            }
            if ($hasCartKey) {
                $table->dropColumn('cart_key');
            }
        });
    }
};

