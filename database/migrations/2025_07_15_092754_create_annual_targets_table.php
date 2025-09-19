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
        Schema::create('annual_targets', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('post_office_id');
            $table->year('year');
            $table->decimal('target_value', 12, 2)->nullable();
            $table->timestamps();

            $table->unique(['post_office_id', 'year']);
            $table->foreign('post_office_id')->references('location_id')->on('locations');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('annual_targets');
    }
};
