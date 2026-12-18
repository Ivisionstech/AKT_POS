<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommissionProductVideosTable extends Migration
{
    public function up()
    {
        Schema::create('commission_product_videos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('commission_product_id');
            $table->string('video_url')->nullable();       // YouTube / Vimeo / direct link
            $table->string('video_file')->nullable();      // uploaded file path
            $table->string('thumbnail')->nullable();
            $table->string('title')->nullable();
            $table->timestamps();

            $table->index(['commission_product_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('commission_product_videos');
    }
}