<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('current_sks', function (Blueprint $table) {
            $table->id();
            $table->string('fname');
            $table->string('middle_initial')->nullable();
            $table->string('lname');
            $table->string('position');
            $table->integer('age');
            $table->string('address')->nullable();
            $table->string('gender');
            $table->date('birthdate')->nullable();
            $table->string('photo')->nullable();
            $table->json('platform')->nullable();
            $table->json('credentials')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('current_sks');
    }
};
