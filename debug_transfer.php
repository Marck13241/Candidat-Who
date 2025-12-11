<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\RunningOfficial;
use App\Models\Official;
use App\Models\CredentialProof;

echo "Running Officials with proofs: " . RunningOfficial::with('credentialProofs')->get()->filter(function($ro) {
    return $ro->credentialProofs->count() > 0;
})->count() . PHP_EOL;

echo "Total Officials: " . Official::count() . PHP_EOL;

$runningOfficials = RunningOfficial::with('credentialProofs')->get();
foreach ($runningOfficials as $ro) {
    if ($ro->credentialProofs->count() > 0) {
        echo "Running Official ID {$ro->id}: {$ro->fname} {$ro->lname} ({$ro->email}, {$ro->position}) - Proofs: {$ro->credentialProofs->count()}" . PHP_EOL;
        $matchingOfficial = Official::where('email', $ro->email)->where('position', $ro->position)->first();
        if ($matchingOfficial) {
            echo "  -> Matching Official ID {$matchingOfficial->id}: {$matchingOfficial->fname} {$matchingOfficial->lname}" . PHP_EOL;
        } else {
            echo "  -> No matching Official found" . PHP_EOL;
        }
    }
}
