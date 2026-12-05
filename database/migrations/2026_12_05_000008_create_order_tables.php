<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('type', 10);
            $table->unsignedInteger('value');
            $table->unsignedInteger('max_discount')->nullable();
            $table->unsignedInteger('min_spend')->default(0);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->unsignedInteger('usage_limit')->nullable();
            $table->unsignedInteger('used_count')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('number', 20)->unique();
            $table->string('request_id', 64)->nullable()->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 100);
            $table->string('phone', 20)->index();
            $table->string('email', 190);
            $table->string('district', 100);
            $table->string('area', 150);
            $table->string('address', 500);
            $table->string('note', 500)->nullable();
            $table->string('payment_method', 30);
            $table->string('payment_status', 10)->default('unpaid');
            $table->string('payment_reference', 100)->nullable();
            $table->unsignedTinyInteger('stage')->default(0);
            $table->timestamp('cancelled_at')->nullable();
            $table->unsignedBigInteger('subtotal');
            $table->unsignedBigInteger('discount')->default(0);
            $table->string('coupon_code', 40)->nullable();
            $table->unsignedInteger('shipping');
            $table->string('zone', 100);
            $table->unsignedBigInteger('total');
            $table->string('source', 10)->default('cart');
            $table->string('admin_note', 1000)->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('slug')->nullable();
            $table->string('sku', 100)->nullable();
            $table->string('image', 500)->nullable();
            $table->unsignedBigInteger('price');
            $table->unsignedInteger('qty');
            // False for pre-orders, which never took units out of stock.
            $table->boolean('took_stock')->default(true);
            $table->timestamps();
        });

        Schema::create('order_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('admin_id')->nullable()->constrained()->nullOnDelete();
            $table->string('label', 190);
            $table->timestamps();
        });

        // The two sample coupons shown while the site was a preview. They start switched off outside local and test setups.
        $active = app()->environment('local', 'testing');
        foreach ([
            ['code' => 'BESTOW5', 'type' => 'percent', 'value' => 5, 'max_discount' => 3000, 'min_spend' => 5000],
            ['code' => 'WELCOME500', 'type' => 'flat', 'value' => 500, 'max_discount' => null, 'min_spend' => 10000],
        ] as $coupon) {
            DB::table('coupons')->insert($coupon + ['is_active' => $active, 'created_at' => now(), 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_events');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('coupons');
    }
};
