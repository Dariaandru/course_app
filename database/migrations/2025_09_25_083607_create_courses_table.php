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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('category');
            $table->string('target');
            $table->string('main_image');
            $table->string('name');
            $table->string('length');
            $table->string('employment');
            $table->string('portfolio');
            $table->string('description_image');
            $table->string('intern');
            $table->string('advan_header');
            $table->string('advan1_title');
            $table->string('advan1_text');
            $table->string('advan2_title');
            $table->string('advan2_text');
            $table->string('advan3_title');
            $table->string('advan3_text');
            $table->string('advan4_title');
            $table->string('advan4_text');
            $table->integer('price');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
