<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTemplesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('temples', function (Blueprint $table) {
            $table->id();
            $table->string('tagline')->nullable();
            $table->string('temple_name');
            $table->string('location');
            $table->string('landmark')->nullable();
            $table->text('history_significance')->nullable();
            $table->text('rituals')->nullable();
            $table->time('opening_time')->nullable();
            $table->time('closing_time')->nullable();
            $table->text('trust_info')->nullable();
            $table->text('facilities_guidelines')->nullable();
            $table->text('how_to_reach')->nullable();
            $table->enum('status', ['pending', 'approved', 'banned'])->default('pending');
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
        Schema::dropIfExists('temples');
    }
}
