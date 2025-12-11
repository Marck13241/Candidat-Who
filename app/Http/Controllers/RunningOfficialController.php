<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RunningOfficial;
use App\Models\Official;
use App\Models\CredentialProof;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;


class RunningOfficialController extends Controller
{
    // Display all running barangay officials
    public function index()
    {
        $captains = RunningOfficial::with('feedbacks')->where('position', 'Barangay Captain')->get();
        $kagawads = RunningOfficial::with('feedbacks')->where('position', 'Barangay Kagawad')->get();

        if (auth('admin')->check()) {
            return view('runningofficials.index', compact('captains', 'kagawads'));
        } elseif (auth('web')->check()) {
            return view('runningofficials.user', compact('captains', 'kagawads'));
        } else {
            return view('runningofficials.public', compact('captains', 'kagawads'));
        }
    }

    // Print list of candidates
    public function printList()
    {
        $captains = RunningOfficial::where('position', 'Barangay Captain')->get();
        $kagawads = RunningOfficial::where('position', 'Barangay Kagawad')->get();

        return view('runningofficials.print', compact('captains', 'kagawads'));
    }

    public function show(RunningOfficial $runningofficial)
    {
        $runningofficial->load('feedbacks', 'credentialProofs', 'projects');
        return view('runningofficials.show', compact('runningofficial'));
    }

    public function create()
    {
        return view('runningofficials.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fname' => 'required|string|max:255',
            'middle_initial' => 'nullable|string|max:5',
            'lname' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'age' => 'required|integer|min:18',
            'address' => 'required|string',
            'gender' => 'required|string',
            'birthdate' => 'required|date',
            'platform' => 'nullable|array',
            'credentials' => 'nullable|array',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|max:2048',
            'proofs.*.title' => 'required|string|max:255',
            'proofs.*.type' => 'required|in:educational_certificate,government_id,professional_license,birth_certificate,police_clearance,barangay_clearance,voters_id,tax_identification,other',
            'proofs.*.document' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
            'proofs.*.description' => 'nullable|string|max:1000',
        ]);

        // Encode platform & credentials arrays as JSON
        $validated['platform'] = !empty($request->platform) ? array_filter($request->platform) : null;
        $validated['credentials'] = !empty($request->credentials) ? array_filter($request->credentials) : null;

        // Check if email is already taken
        if (RunningOfficial::where('email', $validated['email'])->exists()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'The email address is already taken.',
                    'type' => 'warning'
                ]);
            } else {
                return redirect()->back()->with('warning', 'The email address is already taken.');
            }
        }

        // Check if credentials and proofs match BEFORE storing any data
        $credentialsCount = !empty($validated['credentials']) ? count($validated['credentials']) : 0;
        $proofsCount = $request->has('proofs') ? count($request->proofs) : 0;

        if ($credentialsCount != $proofsCount) {
            $message = '';
            $type = '';
            if ($proofsCount == 0) {
                $message = 'Credentials added. Please add credential proofs to match the number of credentials.';
                $type = 'warning';
            } else {
                $message = "Number of credential proofs ($proofsCount) must match number of credentials ($credentialsCount).";
                $type = 'error';
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                    'type' => $type
                ]);
            } else {
                return redirect()->back()->with($type, $message);
            }
        }

        // Handle photo only if validation passes
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('running_officials/photos', 'public');
        }

        // Create running official
        $official = RunningOfficial::create($validated);

        // Log the activity
        ActivityLog::log('created', $official, "Added new running official: {$official->fname} {$official->lname} ({$official->position})");

        // Save credential proofs
        if ($request->has('proofs')) {
            foreach ($request->proofs as $index => $proof) {
                if ($request->file("proofs.$index.document")) {
                    $filePath = $request->file("proofs.$index.document")->store('credential_proofs', 'public');
                    $official->credentialProofs()->create([
                        'title' => $proof['title'],
                        'credential_type' => $proof['type'],
                        'description' => $proof['description'] ?? null,
                        'document_path' => $filePath,
                        'status' => 'pending',
                        'submitted_for_name' => $official->fname . ' ' . ($official->middle_initial ? $official->middle_initial . ' ' : '') . $official->lname,
                        'submitted_for_position' => $official->position,
                    ]);
                }
            }
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Running Official and credential proofs saved successfully!',
                'redirect' => route('admin.runningofficials.index')
            ]);
        } else {
            return redirect()->route('admin.runningofficials.index')
                             ->with('success', 'Running Official and credential proofs saved successfully!');
        }
    }

    public function edit(RunningOfficial $runningofficial)
    {
        $runningofficial->load('credentialProofs');
        return view('runningofficials.edit', compact('runningofficial'));
    }

    public function update(Request $request, RunningOfficial $runningofficial)
    {
        $data = $request->validate([
            'fname'          => 'required|string|max:255',
            'middle_initial' => 'nullable|string|max:10',
            'lname'          => 'required|string|max:255',
            'gender'         => 'nullable|string',
            'birthdate'      => 'nullable|date',
            'address'        => 'nullable|string|max:255',
            'position'       => 'required|string',
            'phone'          => 'nullable|string|max:20',
            'email'          => 'nullable|email|max:255',
            'photo'          => 'nullable|image|max:2048',
            'platform'       => 'nullable|array',
            'credentials'    => 'nullable|array',
        ]);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            if ($runningofficial->photo && Storage::disk('public')->exists($runningofficial->photo)) {
                Storage::disk('public')->delete($runningofficial->photo);
            }
            $data['photo'] = $request->file('photo')->store('running_officials/photos', 'public');
        }

        // Normalize arrays
        $data['platform'] = is_array($request->platform)
            ? array_values(array_filter($request->platform, fn($v) => !is_null($v) && $v !== ''))
            : [];
        $data['credentials'] = is_array($request->credentials)
            ? array_values(array_filter($request->credentials, fn($v) => !is_null($v) && $v !== ''))
            : [];

        // Update running official
        $runningofficial->update($data);

        // Validate credentials vs proofs
        if (!$runningofficial->hasMatchingProofs()) {
            $credentialsCount = count($data['credentials'] ?? []);
            $proofsCount = $runningofficial->credentialProofs()->count();

            if ($proofsCount == 0) {
                return redirect()->back()->with('warning', 'Credentials added. Please add credential proofs to match the number of credentials.');
            } else {
                return redirect()->back()->with('error', "Number of credential proofs ($proofsCount) must match number of credentials ($credentialsCount).");
            }
        }

        return redirect()->route('admin.runningofficials.index')
                         ->with('success', 'Running official updated successfully.');
    }

    public function destroy(RunningOfficial $runningofficial)
    {
        // Log the activity before deletion
        ActivityLog::log('deleted', $runningofficial, "Deleted running official: {$runningofficial->fname} {$runningofficial->lname} ({$runningofficial->position})");

        if ($runningofficial->photo) {
            Storage::disk('public')->delete($runningofficial->photo);
        }

        foreach ($runningofficial->credentialProofs as $proof) {
            if ($proof->document_path) {
                Storage::disk('public')->delete($proof->document_path);
            }
        }

        $runningofficial->delete();

        return redirect()->route('admin.runningofficials.index')
                        ->with('success', 'Running Official deleted successfully.');
    }

    public function markAsWinner(RunningOfficial $runningofficial)
    {
        try {
            // Handle Barangay Captain
            if ($runningofficial->position === 'Barangay Captain') {
                // Check if there's an existing Barangay Captain in Officials
                $existingCaptain = Official::where('position', 'Barangay Captain')->first();

                // If one exists, make them former captain (projects stay with them)
                if ($existingCaptain) {
                    $existingCaptain->update(['position' => 'Former Barangay Captain']);
                }

                // Create new Barangay Captain in Officials
                $official = Official::create([
                    'fname' => $runningofficial->fname,
                    'middle_initial' => $runningofficial->middle_initial,
                    'lname' => $runningofficial->lname,
                    'age' => $runningofficial->age,
                    'address' => $runningofficial->address,
                    'gender' => $runningofficial->gender,
                    'birthdate' => $runningofficial->birthdate,
                    'position' => 'Barangay Captain',
                    'photo' => $runningofficial->photo,
                    'platform' => $runningofficial->platform,
                    'credentials' => $runningofficial->credentials,
                    'email' => $runningofficial->email,
                    'phone' => $runningofficial->phone,
                ]);

                // Log the activity
                ActivityLog::log('promoted', $official, "Promoted running official to Barangay Captain: {$official->fname} {$official->lname}");

                // Transfer credential proofs from running official
                $proofsCount = \App\Models\CredentialProof::where('credentialable_id', $runningofficial->id)
                    ->where('credentialable_type', 'App\\Models\\RunningOfficial')
                    ->count();

                \Log::info("Transferring {$proofsCount} credential proofs from RunningOfficial ID {$runningofficial->id} to Official ID {$official->id}");

                $updated = \App\Models\CredentialProof::where('credentialable_id', $runningofficial->id)
                    ->where('credentialable_type', 'App\\Models\\RunningOfficial')
                    ->update([
                        'credentialable_id' => $official->id,
                        'credentialable_type' => 'App\\Models\\Official',
                        'submitted_for_name' => $official->fname . ' ' . ($official->middle_initial ? $official->middle_initial . ' ' : '') . $official->lname,
                        'submitted_for_position' => $official->position,
                        'status' => 'approved',
                        'verified_by' => null,
                        'verification_notes' => 'Auto-approved upon promotion to barangay official',
                        'verified_at' => now(),
                    ]);

                \Log::info("Updated {$updated} credential proof records");

                // Transfer projects from running official
                \App\Models\Project::where('candidate_id', $runningofficial->id)
                    ->where('candidate_type', 'App\Models\RunningOfficial')
                    ->update([
                        'candidate_id' => $official->id,
                        'candidate_type' => 'App\Models\Official',
                    ]);

                if ($official) {
                    $runningofficial->delete();
                }
            }

            // Handle Barangay Kagawads
            elseif ($runningofficial->position == 'Barangay Kagawad') {
                $currentKagawadsCount = Official::where('position', 'Barangay Kagawad')->count();
                $maxKagawads = 7;

                // If 7 Barangay Kagawads already exist, make the oldest former kagawad
                if ($currentKagawadsCount >= $maxKagawads) {
                    $oldestKagawad = Official::where('position', 'Barangay Kagawad')
                        ->orderBy('created_at', 'asc')
                        ->first();

                    if ($oldestKagawad) {
                        $oldestKagawad->update(['position' => 'Former Barangay Kagawad']);
                    }
                }

                // Create new Barangay Kagawad in Officials
                $official = Official::create([
                    'fname' => $runningofficial->fname,
                    'middle_initial' => $runningofficial->middle_initial,
                    'lname' => $runningofficial->lname,
                    'age' => $runningofficial->age,
                    'address' => $runningofficial->address,
                    'gender' => $runningofficial->gender,
                    'birthdate' => $runningofficial->birthdate,
                    'position' => 'Barangay Kagawad',
                    'photo' => $runningofficial->photo,
                    'platform' => $runningofficial->platform,
                    'credentials' => $runningofficial->credentials,
                    'email' => $runningofficial->email,
                    'phone' => $runningofficial->phone,
                ]);

                // Log the activity
                ActivityLog::log('promoted', $official, "Promoted running official to Barangay Kagawad: {$official->fname} {$official->lname}");

                // Transfer credential proofs
                \App\Models\CredentialProof::where('credentialable_id', $runningofficial->id)
                    ->where('credentialable_type', 'App\\Models\\RunningOfficial')
                    ->update([
                        'credentialable_id' => $official->id,
                        'credentialable_type' => 'App\\Models\\Official',
                        'submitted_for_name' => $official->fname . ' ' . ($official->middle_initial ? $official->middle_initial . ' ' : '') . $official->lname,
                        'submitted_for_position' => $official->position,
                        'status' => 'approved',
                        'verified_by' => null,
                        'verification_notes' => 'Auto-approved upon promotion to barangay official',
                        'verified_at' => now(),
                    ]);

                // Transfer projects
                \App\Models\Project::where('candidate_id', $runningofficial->id)
                    ->where('candidate_type', 'App\Models\RunningOfficial')
                    ->update([
                        'candidate_id' => $official->id,
                        'candidate_type' => 'App\Models\Official',
                    ]);

                // Delete the running official after transferring
                if ($official) {
                    $runningofficial->delete();
                }
            }

            return redirect()->route('brgyofficials.index')
                             ->with('success', 'Running official promoted to barangay official successfully.');
        } catch (\Exception $e) {
            \Log::error('Mark as Winner Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error promoting official: ' . $e->getMessage());
        }
    }
}
