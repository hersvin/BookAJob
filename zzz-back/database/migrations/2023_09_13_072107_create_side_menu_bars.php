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
        Schema::create('side_menu_bars', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->string('menu_bar_title');
            $table->string('icon');
            $table->string('type_title');
            $table->string('route_link_name');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('side_menu_bars');
    }
};
