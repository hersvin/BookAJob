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
        Schema::create('posting_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booker_id')->constrained('users');
            $table->foreignId('fow_id')->constrained('field_of_work');
            $table->text('scope_of_works');
            $table->integer('price');
            $table->date('work_duration');
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posting_records');
    }
};
