<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create ('monthly_delivered_details', function (Blueprint $table) {
            $table->bigIncrements('monthly_delivered_id');
            $table->bigInteger('data_Entry_id');
            $table->bigInteger('item_id');
            $table->integer('quantity');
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
        Schema::dropIfExists('monthly_delivered_details');
    }
};
