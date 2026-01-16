<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('shopify_stores', function (Blueprint $table) {
            $table->id();
            $table->string('shop_domain')->unique();
            $table->string('access_token');
            $table->string('api_version')->default('2024-10');
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('shopify_stores');
    }
};
