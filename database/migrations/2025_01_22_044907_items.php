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
        Schema::create ('items', function (Blueprint $table) {
            $table->bigIncrements('itemid');
            $table->string('item_name');
            $table->timestamps();
            $table->integer('column_no')->default(1);
            $table->string('item_category')->nullable(); // Added nullable column
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('items');
    }
};
