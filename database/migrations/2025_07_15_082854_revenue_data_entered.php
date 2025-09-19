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
        Schema::create('revenue_data_entered', function (Blueprint $table) {
            $table->bigIncrements('revenueEntry_id');
            $table->integer('location_Id');
            $table->date('month');
            $table->integer('userId');
            $table->enum('status', ['Pending', 'Updated', 'Deleted']);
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
