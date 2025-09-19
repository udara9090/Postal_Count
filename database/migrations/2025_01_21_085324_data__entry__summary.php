<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('data_entry_summary', function (Blueprint $table) {
            $table->bigIncrements('data_Entry_id');
            $table->bigInteger('daily_Date_id');
            $table->bigInteger('location_id');
            $table->bigInteger('user_id');
            $table->bigInteger('data_entry_location_id');
            $table->enum('status', ['Completed','Pending', 'Updated', 'Deleted']);
            $table->bigInteger('dpmg_id');
            $table->bigInteger('divsuprtnd_id');
            $table->bigInteger('updated_by')->nullable();
            $table->bigInteger('deleted_by')->nullable();

            // Default timestamps with current timestamp behavior
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    public function down()
    {
        Schema::dropIfExists('data_entry_summary');
    }

};
