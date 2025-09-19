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
        Schema::create('revenue_details', function (Blueprint $table) {
            $table->bigIncrements('revenueDetails_id');
            $table->integer('revenueEntry_id');
            $table->integer('rItem_id');
            $table->decimal('Bill_Value',12,2);
            $table->integer('Qty');
            $table->decimal('Revenue',12,2);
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
        //
    }
};
