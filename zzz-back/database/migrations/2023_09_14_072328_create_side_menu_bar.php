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
        Schema::create('side_menu_bar', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->string('menu_bar_desc');
            $table->string('icon');
            $table->string('type_title');
            $table->string('router_link_name');
            $table->boolean('active')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('side_menu_bar');
    }
};
