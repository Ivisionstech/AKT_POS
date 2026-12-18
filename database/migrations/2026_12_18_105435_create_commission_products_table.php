<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommissionProductsTable extends Migration
{
    public function up()
    {
        Schema::create('commission_products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('business_id');
            $table->unsignedBigInteger('seller_id');      // commission_sellers.id
            $table->unsignedBigInteger('product_id');     // products.id
            $table->unsignedBigInteger('variation_id')->nullable(); // variations.id (optional)
            $table->decimal('commission_percent', 5, 2)->default(0);
            $table->decimal('price', 22, 4)->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(1);
            $table->timestamps();

            $table->index(['business_id', 'seller_id', 'is_active']);
            $table->index(['product_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('commission_products');
    }
}