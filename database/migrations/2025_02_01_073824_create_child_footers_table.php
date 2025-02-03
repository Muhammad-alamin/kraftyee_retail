<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateChildFootersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('child_footers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_footer_id')->nullable();
            $table->foreign('parent_footer_id')->references('id')->on('parent_footers')->onDelete('cascade');
            $table->string('child_footer_name')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('child_footers');
    }
}
