<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('admin_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('type'); // notification type (e.g., 'feedback', 'verification', 'system')
            $table->string('title');
            $table->text('message');
            $table->json('data')->nullable(); // additional data for the notification
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        // Optional: enforce at least one of user_id or admin_id is not null
        // Note: SQLite doesn't support CHECK constraints in ALTER TABLE, so this is commented out for testing
        // DB::statement('ALTER TABLE notifications ADD CONSTRAINT check_user_or_admin CHECK (user_id IS NOT NULL OR admin_id IS NOT NULL)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
