<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TransferCredentialProofsToCurrentSK extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:transfer-credential-proofs-to-current-s-k';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Transfer credential proofs from RunningSk to CurrentSK for officials that have been marked as winners';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $currentSKs = \App\Models\CurrentSK::all();

        foreach ($currentSKs as $currentSk) {
            // Find matching RunningSk by email and position
            $runningSk = \App\Models\RunningSk::where('email', $currentSk->email)
                ->where('position', $currentSk->position)
                ->first();

            if ($runningSk) {
                // Transfer proofs
                \App\Models\CredentialProof::where('credentialable_id', $runningSk->id)
                    ->where('credentialable_type', \App\Models\RunningSk::class)
                    ->update([
                        'credentialable_id' => $currentSk->id,
                        'credentialable_type' => \App\Models\CurrentSK::class
                    ]);

                $this->info("Transferred proofs for {$currentSk->fname} {$currentSk->lname}");
            }
        }

        $this->info('Transfer completed.');
    }
}
