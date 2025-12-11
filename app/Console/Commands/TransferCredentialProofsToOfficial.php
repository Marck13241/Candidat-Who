<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Official;
use App\Models\RunningOfficial;
use App\Models\CredentialProof;

class TransferCredentialProofsToOfficial extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:transfer-credential-proofs-to-official';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Transfer credential proofs from RunningOfficial to Official for officials that have been marked as winners';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $officials = Official::all();

        foreach ($officials as $official) {
            // Find matching RunningOfficial by email and position
            $runningOfficial = RunningOfficial::where('email', $official->email)
                ->where('position', $official->position)
                ->first();

            if ($runningOfficial) {
                $proofsCount = CredentialProof::where('credentialable_id', $runningOfficial->id)
                    ->where('credentialable_type', RunningOfficial::class)
                    ->count();

                \Log::info("TransferCredentialProofsToOfficial: Found matching RunningOfficial ID {$runningOfficial->id} for Official ID {$official->id}, proofs count: {$proofsCount}");

                // Transfer proofs
                $updated = CredentialProof::where('credentialable_id', $runningOfficial->id)
                    ->where('credentialable_type', RunningOfficial::class)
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

                \Log::info("TransferCredentialProofsToOfficial: Updated {$updated} proofs for Official ID {$official->id}");

                $this->info("Transferred proofs for {$official->fname} {$official->lname}");
            } else {
                \Log::info("TransferCredentialProofsToOfficial: No matching RunningOfficial found for Official ID {$official->id} ({$official->email}, {$official->position})");
            }
        }

        $this->info('Transfer completed.');
    }
}
