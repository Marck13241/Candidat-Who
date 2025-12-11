<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Official;
use App\Models\RunningSk;
use App\Models\CredentialProof;

class TransferCredentialProofsToOfficialFromSK extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:transfer-credential-proofs-to-official-from-sk';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Transfer credential proofs from RunningSk to Official for officials that have been marked as winners';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $officials = Official::all();

        foreach ($officials as $official) {
            // Find matching RunningSk by email and position
            $runningSk = RunningSk::where('email', $official->email)
                ->where('position', $official->position)
                ->first();

            if ($runningSk) {
                $proofsCount = CredentialProof::where('credentialable_id', $runningSk->id)
                    ->where('credentialable_type', RunningSk::class)
                    ->count();

                \Log::info("TransferCredentialProofsToOfficialFromSK: Found matching RunningSk ID {$runningSk->id} for Official ID {$official->id}, proofs count: {$proofsCount}");

                // Transfer proofs
                $updated = CredentialProof::where('credentialable_id', $runningSk->id)
                    ->where('credentialable_type', RunningSk::class)
                    ->update([
                        'credentialable_id' => $official->id,
                        'credentialable_type' => Official::class,
                        'submitted_for_name' => $official->fname . ' ' . ($official->middle_initial ? $official->middle_initial . ' ' : '') . $official->lname,
                        'submitted_for_position' => $official->position,
                        'status' => 'approved',
                        'verified_by' => 1, // Assuming admin id 1, or you can set to null if not available
                        'verification_notes' => 'Auto-approved upon promotion to barangay official',
                        'verified_at' => now(),
                    ]);

                \Log::info("TransferCredentialProofsToOfficialFromSK: Updated {$updated} proofs for Official ID {$official->id}");

                $this->info("Transferred proofs for {$official->fname} {$official->lname}");
            } else {
                \Log::info("TransferCredentialProofsToOfficialFromSK: No matching RunningSk found for Official ID {$official->id} ({$official->email}, {$official->position})");
            }
        }

        $this->info('Transfer completed.');
    }
}
