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
        Schema::create('booking_records', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number');
            $table->integer('booker_id'); // from registered bookers
            $table->integer('worker_id'); // from registered workers
            $table->string('status');
            // $table->string('contact_person')->nullable();
            // $table->string('address')->nullable();
            // $table->string('longitude')->nullable(); //booker's location
            // $table->string('latitude')->nullable(); // booker's location
            // $table->text('remarks')->nullable(); // Also scope of works
            // $table->integer('price');
            // $table->string('work');
            // $table->string('contact_number')->nullable();
            // $table->string('workerlong')->nullable();
            // $table->string('workerlat')->nullable();
            $table->integer('posting_id');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_records');
    }
};
