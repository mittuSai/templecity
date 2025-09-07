<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pujas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('temple_id');
            $table->string('name');
            $table->string('type');
            $table->date('first_date');
            $table->date('last_date')->nullable();
            $table->string('duration')->nullable();
            $table->enum('frequency', ['daily', 'weekly', 'monthly']);
            $table->decimal('amount', 10, 2);
            $table->text('about')->nullable();
            $table->text('procedure')->nullable();
            $table->text('slokam')->nullable();
            $table->text('benefits')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(1);
            $table->timestamps();

            $table->foreign('temple_id')->references('id')->on('temples')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pujas');
    }
};
