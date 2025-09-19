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
        Schema::create('revenue_items', function (Blueprint $table) {
            $table->bigIncrements('rItem_id');
            $table->integer('itemNo');
            $table->string('item_Name');
            $table->string('object_code')->nullable();
            $table->string('sub_object_code')->nullable();
            $table->decimal('percentage', 12, 2)->default(0)->nullable();
            $table->decimal('fixAmount')->default(0)->nullable();
            $table->boolean('qty_needed');
            $table->boolean('value_needed');
            $table->boolean('percentage_needed');
            $table->boolean('fixAmount_needed');
            $table->boolean('subTotal_needed');
            $table->boolean('optional');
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
        
    }
};
