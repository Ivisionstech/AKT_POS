<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommissionProductImagesTable extends Migration
{
    public function up()
    {
        Schema::create('commission_product_images', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('commission_product_id');
            $table->string('image_path');   // relative to public/ (e.g. uploads/commission_products/xyz.jpg)
            $table->timestamps();

            $table->index(['commission_product_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('commission_product_images');
    }
}