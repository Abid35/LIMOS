<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('shopify_order_id')->unique();
            $table->foreignId('shopify_store_id')->constrained('shopify_stores')->cascadeOnDelete();
            $table->string('order_number')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('customer_phone')->nullable();
            $table->json('shipping_address')->nullable();
            $table->decimal('total_price', 12, 2)->nullable();
            $table->string('currency')->nullable();
            $table->string('status')->default('unassigned'); // unassigned, assigned, confirmed, packed, out-for-delivery, delivered, cancelled, returned
            $table->text('shopify_tags')->nullable();
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('orders');
    }
};
