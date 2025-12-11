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
        Schema::table('credential_proofs', function (Blueprint $table) {
            $table->string('submitted_for_name')->nullable()->after('credentialable_type');
            $table->string('submitted_for_position')->nullable()->after('submitted_for_name');
        });

        // Populate the new fields for existing records
        DB::statement("
            UPDATE credential_proofs cp
            LEFT JOIN running_officials ro ON cp.credentialable_id = ro.id AND cp.credentialable_type = 'App\\\\Models\\\\RunningOfficial'
            LEFT JOIN officials o ON cp.credentialable_id = o.id AND cp.credentialable_type = 'App\\\\Models\\\\Official'
            LEFT JOIN running_sks rsk ON cp.credentialable_id = rsk.id AND cp.credentialable_type = 'App\\\\Models\\\\RunningSk'
            LEFT JOIN current_sks csk ON cp.credentialable_id = csk.id AND cp.credentialable_type = 'App\\\\Models\\\\CurrentSK'
            SET cp.submitted_for_name = COALESCE(
                CONCAT(ro.fname, ' ', COALESCE(CONCAT(ro.middle_initial, ' '), ''), ro.lname),
                CONCAT(o.fname, ' ', COALESCE(CONCAT(o.middle_initial, ' '), ''), o.lname),
                CONCAT(rsk.fname, ' ', COALESCE(CONCAT(rsk.middle_initial, ' '), ''), rsk.lname),
                CONCAT(csk.fname, ' ', COALESCE(CONCAT(csk.middle_initial, ' '), ''), csk.lname)
            ),
            cp.submitted_for_position = COALESCE(ro.position, o.position, rsk.position, csk.position)
            WHERE cp.submitted_for_name IS NULL OR cp.submitted_for_position IS NULL
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('credential_proofs', function (Blueprint $table) {
            $table->dropColumn(['submitted_for_name', 'submitted_for_position']);
        });
    }
};
