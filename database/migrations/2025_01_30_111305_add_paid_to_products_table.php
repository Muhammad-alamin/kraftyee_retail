<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPaidToProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('hs_code')->after('product_regular_price')->nullable();
            $table->string('shipping_price')->after('hs_code')->nullable();
            $table->string('shipping_weight')->after('shipping_price')->nullable();
            $table->string('shipping_time')->after('shipping_weight')->nullable();
            $table->string('processing_fee')->after('shipping_time')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            //
        });
    }
}
