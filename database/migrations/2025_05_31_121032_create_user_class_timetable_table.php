<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_class_timetable', function (Blueprint $table) {
            $table->id();
            $table->string('class_name'); 
            $table->integer('no_of_days'); 
            $table->integer('no_of_periods'); 
            $table->time('start_time'); 
            $table->integer('duration_minutes');
            $table->integer('no_of_breaks'); 
            $table->integer('created_by'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_class_timetable');
    }
};
