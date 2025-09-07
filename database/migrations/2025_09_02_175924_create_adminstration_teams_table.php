<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdminstrationTeamsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('administration_teams', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('temple_id')->constrained('temples')->onDelete('cascade'); // foreign key reference
            $table->string('image')->nullable();     // image path or URL
            $table->string('position');              // designation/role
            $table->string('name');                  // team member name
            $table->text('about')->nullable();       // details/description (textarea)
            $table->timestamps();

            // if temple_id references temples table
            $table->foreign('temple_id')->references('id')->on('temples')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('adminstration_teams');
    }
}
