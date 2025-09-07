<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdatePlansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Step 1: Rename price to monthly_price
        Schema::table('plans', function (Blueprint $table) {
            $table->renameColumn('price', 'monthly_price');
        });

        // Step 2: Add new columns after monthly_price
        Schema::table('plans', function (Blueprint $table) {
            $table->decimal('yearly_price', 10, 2)->after('monthly_price');
            $table->boolean('is_active')->default(1)->after('yearly_price');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Step 1: Drop added columns
        Schema::table('plans', function (Blueprint $table) {
            $table->dropColumn('yearly_price');
            $table->dropColumn('is_active');
        });

        // Step 2: Rename back monthly_price → price
        Schema::table('plans', function (Blueprint $table) {
            $table->renameColumn('monthly_price', 'price');
        });
    }
}
