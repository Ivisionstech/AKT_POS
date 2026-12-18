<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommissionsTable extends Migration
{
    public function up()
    {
        Schema::create('commissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('business_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('contact_id')->nullable();
            $table->unsignedBigInteger('transaction_id')->nullable();
            $table->decimal('amount', 22, 4)->default(0);
            $table->string('commission_type')->default('percent'); // percent / fixed
            $table->decimal('commission_value', 22, 4)->default(0);
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['business_id', 'transaction_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('commissions');
    }
}