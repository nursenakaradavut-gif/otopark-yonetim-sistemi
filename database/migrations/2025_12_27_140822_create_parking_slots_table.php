<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateParkingSlotsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up() 
    {
       Schema::create('parking_slots', function (Blueprint $table) {
        $table->id();
        $table->string('slot_number')->unique(); // Örn: A-1, B-5
        $table->integer('floor'); // Bulunduğu kat (0, 1, -1 vb.)
        $table->enum('type', ['standard', 'disabled', 'electric'])->default('standard'); // Park yeri tipi
        $table->enum('status', ['available', 'occupied', 'reserved'])->default('available'); // Durumu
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
        Schema::dropIfExists('parking_slots');
    }
}
