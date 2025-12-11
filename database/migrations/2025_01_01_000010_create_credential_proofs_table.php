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
        Schema::create('credential_proofs', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Name/description of the credential
            $table->enum('credential_type', [
                'educational_certificate',
                'government_id',
                'professional_license',
                'birth_certificate',
                'police_clearance',
                'barangay_clearance',
                'voters_id',
                'tax_identification',
                'other'
            ]); // Type of credential
            $table->string('document_path'); // Path to uploaded document
            $table->text('description')->nullable(); // Optional description
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending'); // Verification status
            $table->unsignedBigInteger('verified_by')->nullable(); // Admin who verified
            $table->text('verification_notes')->nullable(); // Admin notes during verification
            $table->timestamp('verified_at')->nullable(); // When it was verified

            // Polymorphic relationship to candidates or officials
            $table->unsignedBigInteger('credentialable_id');
            $table->string('credentialable_type'); // App\Models\Candidate or App\Models\Official

            $table->timestamps();
            $table->timestamp('archived_at')->nullable();

            // Indexes for performance
            $table->index(['credentialable_type', 'credentialable_id']);
            $table->index('status');
            $table->index('credential_type');

            // Foreign key constraint
            $table->foreign('verified_by')->references('id')->on('admins')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('credential_proofs');
    }
};
