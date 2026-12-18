<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCommissionAmountToCommissionProductsTable extends Migration
{
    public function up()
    {
        Schema::table('commission_products', function (Blueprint $table) {
            if (!Schema::hasColumn('commission_products', 'commission_amount')) {
                $table->decimal('commission_amount', 22, 4)->default(0)->after('commission_percent');
            }
        });
    }

    public function down()
    {
        Schema::table('commission_products', function (Blueprint $table) {
            if (Schema::hasColumn('commission_products', 'commission_amount')) {
                $table->dropColumn('commission_amount');
            }
        });
    }
}