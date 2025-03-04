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
        Schema::create ('divsuprtnds', function (Blueprint $table) {
            $table->bigIncrements('divsuprtnd_id');
            $table->string('divsuprtnd_name');
            $table->bigInteger('dpmg_id');
            $table->bigInteger('regact_id');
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
        Schema::dropIfExists('divsuprtnds');
    }
};
