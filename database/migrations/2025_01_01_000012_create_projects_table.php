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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('status', ['previous', 'current', 'upcoming']);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->enum('progress', ['not started', 'in progress', 'completed', 'on hold'])->default('not started');
            $table->unsignedBigInteger('candidate_id');
            $table->string('candidate_type');
            $table->boolean('verified')->default(false);
            $table->string('image')->nullable();
            $table->timestamps();

            $table->index(['candidate_id', 'candidate_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
