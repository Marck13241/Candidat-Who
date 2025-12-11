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
        Schema::create('officials', function (Blueprint $table) {
            $table->id();
            $table->string('fname');
            $table->string('middle_initial')->nullable();
            $table->string('lname');
            $table->string('position')->nullable();
            $table->integer('age');
            $table->string('gender');
            $table->string('address')->nullable();
            $table->date('birthdate')->nullable();
            $table->string('photo')->nullable();
            $table->text('platform')->nullable();
            $table->text('credentials')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('officials');
    }
};
