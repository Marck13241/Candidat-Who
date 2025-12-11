<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RunningSk;
use App\Models\CurrentSK;
use App\Models\CredentialProof;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class RunningSkController extends Controller
{
    // Display all running SK officials
    public function index()
    {
        $chairpersons = RunningSk::with('feedbacks')->where('position', 'Sk Chairperson')->get();
        $members = RunningSk::with('feedbacks')->where('position', 'SK Kagawad')->get();

        if (auth('admin')->check()) {
            return view('runningsk.index', compact('chairpersons', 'members'));
        } elseif (auth('web')->check()) {
            return view('runningsk.user', compact('chairpersons', 'members'));
        } else {
            return view('runningsk.public', compact('chairpersons', 'members'));
        }
    }

    // Show single running SK official
    public function show($id)
    {
        // Fetch the SK official
        $runningsk = RunningSk::with('feedbacks', 'credentialProofs', 'projects')->findOrFail($id);
        
        // Decode platform
        $platform = $runningsk->platform;
        if (is_string($platform)) {
            $platform = json_decode($platform, true);
        }
        if (!is_array($platform)) {
            $platform = [];
        }

        // Decode credentials
        $credentials = $runningsk->credentials;
        if (is_string($credentials)) {
            $credentials = json_decode($credentials, true);
        }
        if (!is_array($credentials)) {
            $credentials = [];
        }

        // Goals / description
        $goals = $runningsk->description 
            ? array_filter(array_map('trim', explode("\n", $runningsk->description))) 
            : [];

        // Pass variables to the Blade view as $runningsk
        return view('runningsk.show', compact('runningsk', 'platform', 'credentials', 'goals'));
    }

    // Show edit form
    public function edit(RunningSk $runningsk)
    {
        $runningsk->load('credentialProofs');
        $runningsk->platform = $runningsk->platform ?? [];
        $runningsk->credentials = $runningsk->credentials ?? [];

        return view('runningsk.edit', ['runningsk' => $runningsk]);
    }

    // Show create form
    public function create()
    {
        return view('runningsk.create');
    }

    // Store new running SK official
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
            'email' => 'required|email|unique:running_sks,email',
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

            return response()->json([
                'success' => false,
                'message' => $message,
                'type' => $type
            ]);
        }

        // Handle photo only if validation passes
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('running_sks/photos', 'public');
        }

        // Create running SK official
        $runningSk = RunningSk::create($validated);

        // Save credential proofs
        if ($request->has('proofs')) {
            foreach ($request->proofs as $index => $proof) {
                if ($request->file("proofs.$index.document")) {
                    $filePath = $request->file("proofs.$index.document")->store('credential_proofs', 'public');
                    $runningSk->credentialProofs()->create([
                        'title' => $proof['title'],
                        'credential_type' => $proof['type'],
                        'description' => $proof['description'] ?? null,
                        'document_path' => $filePath,
                        'status' => 'pending',
                        'submitted_for_name' => $runningSk->fname . ' ' . ($runningSk->middle_initial ? $runningSk->middle_initial . ' ' : '') . $runningSk->lname,
                        'submitted_for_position' => $runningSk->position,
                    ]);
                }
            }
        }

        $message = 'Running SK Official and credential proofs saved successfully!';
        return response()->json([
            'success' => true,
            'message' => $message,
            'redirect' => route('admin.runningsk.index')
        ]);
    }

    // Update running SK official
    public function update(Request $request, RunningSk $runningsk)
    {
        // 1. Validate basic fields
        $data = $request->validate([
            'fname'          => 'required|string|max:255',
            'middle_initial' => 'nullable|string|max:10',
            'lname'          => 'required|string|max:255',
            'gender'         => 'nullable|string',
            'birthdate'      => 'nullable|date',
            'age'            => 'nullable|integer|min:18',
            'address'        => 'nullable|string|max:255',
            'position'       => 'required|string',
            'phone'          => 'nullable|string|max:20',
            'email'          => 'nullable|email|max:255|unique:running_sks,email,' . $runningsk->id,
            'photo'          => 'nullable|image|max:2048',
            'platform'       => 'nullable|array',
            'credentials'    => 'nullable|array',
        ]);

        // 2. Handle photo upload
        if ($request->hasFile('photo')) {
            if ($runningsk->photo && Storage::disk('public')->exists($runningsk->photo)) {
                Storage::disk('public')->delete($runningsk->photo);
            }
            $data['photo'] = $request->file('photo')->store('running_sks/photos', 'public');
        }

        // 3. Calculate age from birthdate if provided
        if ($request->filled('birthdate')) {
            $birthdate = Carbon::parse($request->birthdate);
            $data['age'] = $birthdate->age;
        }

        // 4. Encode platform & credentials arrays
        $data['platform'] = !empty($request->platform) ? array_filter($request->platform) : null;
        $data['credentials'] = !empty($request->credentials) ? array_filter($request->credentials) : null;

        // 5. Validate credentials and proofs match
        $credentialsCount = count($data['credentials'] ?? []);
        $proofsCount = $runningsk->credentialProofs()->count();
        if ($credentialsCount > 0 && $credentialsCount !== $proofsCount) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['credentials' => "Number of credentials ({$credentialsCount}) must match number of credential proofs ({$proofsCount}). Please add or remove proofs accordingly."]);
        }

        // 6. Update running SK official
        $runningsk->update($data);

        return redirect()
            ->route('admin.runningsk.index')
            ->with('success', 'Running SK official updated successfully.');
    }

    // Delete running SK official
    public function destroy(RunningSk $runningsk)
    {
        if ($runningsk->photo) {
            Storage::disk('public')->delete($runningsk->photo);
        }

        foreach ($runningsk->credentialProofs as $proof) {
            if ($proof->document_path) {
                Storage::disk('public')->delete($proof->document_path);
            }
        }

        $runningsk->delete();

        return redirect()->route('admin.runningsk.index')
                         ->with('success', 'Running SK official deleted successfully.');
    }

    // Print list of officials
    public function printList()
    {
        $chairpersons = RunningSk::where('position', 'Sk Chairperson')->get();
        $members = RunningSk::where('position', 'SK Kagawad')->get();

        return view('runningsk.print', compact('chairpersons', 'members'));
    }

    // Mark as winner → move to current SK officials
    public function markAsWinner(RunningSk $runningsk)
    {
        // return $runningsk->position;
        try {
            // Handle SK Chairperson
            if ($runningsk->position === 'SK Chairperson') {
                // Check if there's an existing chairperson in CurrentSK
                $existingChairperson = CurrentSK::where('position', 'SK Chairperson')->first();

                // If one exists, make them former chairperson instead of deleting
                if ($existingChairperson) {
                    $existingChairperson->update(['position' => 'Former SK Chairperson']);
                }

                // Add the new chairperson
                $currentSk = CurrentSK::create([
                    'fname'          => $runningsk->fname,
                    'middle_initial' => $runningsk->middle_initial,
                    'lname'          => $runningsk->lname,
                    'age'            => $runningsk->age,
                    'address'        => $runningsk->address,
                    'gender'         => $runningsk->gender,
                    'birthdate'      => $runningsk->birthdate,
                    'position'       => 'SK Chairperson',
                    'photo'          => $runningsk->photo,
                    'platform'       => $runningsk->platform,
                    'credentials'    => $runningsk->credentials,
                    'email'          => $runningsk->email,
                    'phone'          => $runningsk->phone,
                ]);

                // Transfer credential proofs
                \App\Models\CredentialProof::where('credentialable_id', $runningsk->id)
                    ->where('credentialable_type', \App\Models\RunningSk::class)
                    ->update([
                        'credentialable_id' => $currentSk->id,
                        'credentialable_type' => \App\Models\CurrentSK::class,
                        'submitted_for_name' => $currentSk->fname . ' ' . ($currentSk->middle_initial ? $currentSk->middle_initial . ' ' : '') . $currentSk->lname,
                        'submitted_for_position' => $currentSk->position,
                        'status' => 'approved',
                        'verified_by' => auth('admin')->id(),
                        'verification_notes' => 'Auto-approved upon promotion to current SK',
                        'verified_at' => now(),
                    ]);

                // Transfer projects
                \App\Models\Project::where('candidate_id', $runningsk->id)
                    ->where('candidate_type', 'App\Models\RunningSk')
                    ->update([
                        'candidate_id' => $currentSk->id,
                        'candidate_type' => 'App\Models\CurrentSK',
                    ]);

                if ($currentSk) {
                     $runningsk->delete();
                }
            }

            // Handle SK Kagawads
            elseif ($runningsk->position == 'SK Kagawad') {
                $currentKagawadsCount = CurrentSK::where('position', 'SK Kagawad')->count();
                $maxKagawads = 7;

                // Add new SK Kagawad
                $currentSk = CurrentSK::create([
                    'fname'          => $runningsk->fname,
                    'middle_initial' => $runningsk->middle_initial,
                    'lname'          => $runningsk->lname,
                    'age'            => $runningsk->age,
                    'address'        => $runningsk->address,
                    'gender'         => $runningsk->gender,
                    'birthdate'      => $runningsk->birthdate,
                    'position'       => 'SK Kagawad',
                    'photo'          => $runningsk->photo,
                    'platform'       => $runningsk->platform,
                    'credentials'    => $runningsk->credentials,
                    'email'          => $runningsk->email,
                    'phone'          => $runningsk->phone,
                ]);

                // If 7 SK Kagawads already exist, make oldest former (projects stay with them)
                if ($currentKagawadsCount >= $maxKagawads) {
                    $oldestKagawad = CurrentSK::where('position', 'SK Kagawad')
                        ->orderBy('created_at', 'asc')
                        ->first();

                    if ($oldestKagawad) {
                        $oldestKagawad->update(['position' => 'Former SK Kagawad']);
                    }
                }

                // Transfer credential proofs from running official
                \App\Models\CredentialProof::where('credentialable_id', $runningsk->id)
                    ->where('credentialable_type', \App\Models\RunningSk::class)
                    ->update([
                        'credentialable_id' => $currentSk->id,
                        'credentialable_type' => \App\Models\CurrentSK::class,
                        'status' => 'approved',
                        'verified_by' => auth('admin')->id(),
                        'verification_notes' => 'Auto-approved upon promotion to current SK',
                        'verified_at' => now(),
                    ]);

                // Transfer projects from running official
                \App\Models\Project::where('candidate_id', $runningsk->id)
                    ->where('candidate_type', 'App\Models\RunningSk')
                    ->update([
                        'candidate_id' => $currentSk->id,
                        'candidate_type' => 'App\Models\CurrentSK',
                    ]);

                    if ($currentSk) {
                     $runningsk->delete();
                }
            }

            // Delete the running SK official after transferring


            return redirect()->route('admin.currentsk.index')
                             ->with('success', 'SK Official marked as current successfully.');

        } catch (\Exception $e) {
            \Log::error('Mark SK Official as Winner Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error promoting SK Official: ' . $e->getMessage());
        }
    }
}
