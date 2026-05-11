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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username');
            $table->string('password');
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('suffix')->nullable();
            $table->string('gender');
            $table->date('date_of_birth');
            $table->string('email');
            $table->string('contact_number');
            $table->string('city_address');
            $table->string('street_address');
            $table->boolean('status')->default(1);
            $table->tinyInteger('user_role');
            $table->boolean('isAdmin')->default(0);
            $table->boolean('isVerified')->default(0);
            $table->string('longitude')->nullable();
            $table->string('latitude')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
