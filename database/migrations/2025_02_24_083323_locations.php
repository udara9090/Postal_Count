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
        Schema::create ('locations', function (Blueprint $table) {
            $table->bigIncrements('location_id');
            $table->string('name');
            $table->string('postal_code');
            $table->string('shortcode');
            $table->string('location_type');
            $table->string('class');
            $table->string('email');
            $table->string('contact_number');
            $table->string('fax_number');
            $table->integer('divsup_id')->nullable();
            $table->integer('control_postoffice_id')->nullable();
            $table->integer('geo_location');
            $table->timestamps();

        });

         Schema::table('locations', function (Blueprint $table) {
         $table->index('control_postoffice_id', 'idx_control_postoffice_id');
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
        Schema::table('locations', function (Blueprint $table) {
      //  $table->dropIndex('idx_control_postoffice_id');
    });
    }
};
