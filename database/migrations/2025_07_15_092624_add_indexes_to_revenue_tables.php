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
        Schema::table('revenue_data_entered', function (Blueprint $table) {
        $table->index('month');
        $table->index('location_Id');
    });

    Schema::table('revenue_details', function (Blueprint $table) {
        $table->index('revenueEntry_id');
        $table->index('rItem_id');
    });

    Schema::table('locations', function (Blueprint $table) {
        $table->index('control_postoffice_id');
    });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('revenue_data_entered', function (Blueprint $table) {
        $table->dropIndex(['month']);
        $table->dropIndex(['location_Id']);
    });

    Schema::table('revenue_details', function (Blueprint $table) {
        $table->dropIndex(['revenueEntry_id']);
        $table->dropIndex(['rItem_id']);
    });

    Schema::table('locations', function (Blueprint $table) {
        $table->dropIndex(['control_postoffice_id']);
    });
    }
};
