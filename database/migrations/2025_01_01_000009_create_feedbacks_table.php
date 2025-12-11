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
        // Polls table
        Schema::create('polls', function (Blueprint $table) {
            $table->id();
            $table->string('question');        // The poll question
            $table->timestamps();
        });

        // Poll options table
        Schema::create('poll_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('poll_id')->constrained()->onDelete('cascade'); // Link to poll
            $table->string('option_text');      // The answer option
            $table->unsignedInteger('votes')->default(0); // Number of votes
            $table->timestamps();
        });

        // Feedback table
        Schema::create('feedbacks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('running_sk_id')->nullable();
            $table->foreign('running_sk_id')->references('id')->on('running_sks')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // optional if user is logged in
            $table->string('subject')->nullable();
            $table->text('message')->nullable(); // ✅ FIXED: allow NULL messages
            $table->string('contact_email')->nullable();
            $table->tinyInteger('rating')->nullable(); // optional rating (1-5)
            $table->nullableMorphs('feedbackable'); // Adds feedbackable_type and feedbackable_id
            $table->foreignId('poll_option_id')->nullable()->constrained()->onDelete('set null');
            $table->boolean('verified')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feedbacks');
        Schema::dropIfExists('poll_options');
        Schema::dropIfExists('polls');
    }
};
