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
        Schema::create('interesteds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pr_id')->constrained('posting_records');
            $table->foreignId('worker_id')->constrained('users');
            $table->foreignId('fow_id')->constrained('field_of_work');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interesteds');
    }
};
