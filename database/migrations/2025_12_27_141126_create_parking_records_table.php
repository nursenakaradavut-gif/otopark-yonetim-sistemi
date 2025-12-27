<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateParkingRecordsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
       Schema::create('parking_records', function (Blueprint $table) {
        $table->id();
        // Bu satırın olduğundan ve isminin doğru yazıldığından emin olun:
        $table->foreignId('vehicle_id')->constrained(); 
        $table->foreignId('parking_slot_id')->constrained();
        $table->dateTime('entry_time');
        $table->dateTime('exit_time')->nullable();
        $table->decimal('total_price', 10, 2)->nullable();
        $table->string('status')->default('active');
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
        Schema::dropIfExists('parking_records');
    }
}
