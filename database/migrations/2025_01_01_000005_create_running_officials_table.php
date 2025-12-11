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
        Schema::create('running_officials', function (Blueprint $table) {
            $table->id();
            $table->string('fname', 50);
            $table->string('middle_initial')->nullable();
            $table->string('lname', 50);
            $table->string('position');
            $table->integer('age');
            $table->text('address')->nullable();
            $table->enum('gender', ['Male', 'Female'])->nullable();
            $table->date('birthdate')->nullable();
            $table->json('platform')->nullable();
            $table->json('credentials')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('photo')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('running_officials');
    }
};
