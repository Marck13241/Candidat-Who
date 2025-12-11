<?php

namespace App\Http\Controllers;

use App\Models\CurrentSk;
use App\Models\CredentialProof;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class CurrentSKController extends Controller
{
    // LIST ALL OFFICIALS
    public function index()
    {
        $chairpersons  = CurrentSk::with('feedbacks')->where('position', 'SK Chairperson')->get();
        $kagawads      = CurrentSk::with('feedbacks')->where('position', 'SK Kagawad')->get();
        $officials     = CurrentSk::with('feedbacks')->orderBy('position')->get();

        if (auth('admin')->check()) {
            return view('currentsk.index', compact('chairpersons', 'kagawads', 'officials'));
        } elseif (auth('web')->check()) {
            return view('currentsk.user', compact('chairpersons', 'kagawads', 'officials'));
        } else {
            return view('currentsk.public', compact('chairpersons', 'kagawads', 'officials'));
        }
    }

    // SHOW CREATE FORM
    public function create()
    {
        return view('currentsk.create');
    }

    // STORE NEW OFFICIAL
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
            'email' => 'required|email|unique:current_sks,email',
            'phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|max:2048',
            'proofs.*.title' => 'required|string|max:255',
            'proofs.*.type' => 'required|in:educational_certificate,government_id,professional_license,birth_certificate,police_clearance,SK_clearance,voters_id,tax_identification,other',
            'proofs.*.document' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
            'proofs.*.description' => 'nullable|string|max:1000',
        ]);

        // Handle photo
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('current_sks/photos', 'public');
        }

        // Encode platform & credentials arrays as JSON
        $validated['platform'] = !empty($request->platform) ? array_filter($request->platform) : null;
        $validated['credentials'] = !empty($request->credentials) ? array_filter($request->credentials) : null;

        // Create current SK official
        $currentSk = CurrentSk::create($validated);

        // Save credential proofs
        if ($request->has('proofs')) {
            foreach ($request->proofs as $index => $proof) {
                if ($request->file("proofs.$index.document")) {
                    $filePath = $request->file("proofs.$index.document")->store('credential_proofs', 'public');
                    $currentSk->credentialProofs()->create([
                        'title' => $proof['title'],
                        'credential_type' => $proof['type'],
                        'description' => $proof['description'] ?? null,
                        'document_path' => $filePath,
                        'status' => 'pending',
                        'submitted_for_name' => $currentSk->fname . ' ' . ($currentSk->middle_initial ? $currentSk->middle_initial . ' ' : '') . $currentSk->lname,
                        'submitted_for_position' => $currentSk->position,
                    ]);
                }
            }
        }

        // Check if credentials are added and provide feedback
        if (!$currentSk->hasMatchingProofs()) {
            $credentialsCount = count($validated['credentials'] ?? []);
            $proofsCount = $currentSk->credentialProofs()->count();
            if ($proofsCount == 0) {
                return redirect()
                    ->back()
                    ->with('warning', 'Credentials have been added. Please add credential proofs to match the number of credentials.');
            } else {
                return redirect()
                    ->back()
                    ->with('info', "Current SK saved successfully. You have $credentialsCount credentials and $proofsCount proofs. You can add more proofs later.");
            }
        }

        return redirect()->route('admin.currentsk.index')->with('success', 'Current SK Official and credential proofs saved successfully!');
    }

    // SHOW
    public function show($id)
    {
        // Fetch the current SK official with feedbacks
        $official = CurrentSk::with('feedbacks')->findOrFail($id);

        // Ensure platform and credentials are arrays (handle double-encoded JSON)
        $official->platform = is_array($official->platform) ? $official->platform : json_decode($official->platform, true);
        $official->credentials = is_array($official->credentials) ? $official->credentials : json_decode($official->credentials, true);

        // Pass to Blade
        return view('currentsk.show', compact('official'));
    }

    // SHOW EDIT FORM
    public function edit(CurrentSk $currentsk)
    {
        $currentsk->load('credentialProofs');
        return view('currentsk.edit', compact('currentsk'));
    }

    // UPDATE OFFICIAL
    public function update(Request $request, CurrentSk $currentsk)
    {
        try {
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
                'email'          => 'nullable|email|max:255|unique:current_sks,email,' . $currentsk->id,
                'photo'          => 'nullable|image|max:2048',
                'platform'       => 'nullable|array',
                'credentials'    => 'nullable|array',
            ]);

            // 2. Handle photo upload
            if ($request->hasFile('photo')) {
                if ($currentsk->photo && Storage::disk('public')->exists($currentsk->photo)) {
                    Storage::disk('public')->delete($currentsk->photo);
                }
                $data['photo'] = $request->file('photo')->store('current_sks/photos', 'public');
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
        $proofsCount = $currentsk->credentialProofs()->count();
        if ($credentialsCount > 0 && $credentialsCount !== $proofsCount) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['credentials' => "Number of credentials ({$credentialsCount}) must match number of credential proofs ({$proofsCount}). Please add or remove proofs accordingly."]);
        }

        // 6. Update current SK official
        $currentsk->update($data);

            return redirect()
                ->route('admin.currentsk.index')
                ->with('success', 'Current SK official updated successfully.');
        } catch (\Exception $e) {
            \Log::error('Current SK Update Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error updating official: ' . $e->getMessage());
        }
    }

    // DELETE OFFICIAL
    public function destroy(CurrentSk $currentsk)
    {
        if ($currentsk->photo) {
            Storage::disk('public')->delete($currentsk->photo);
        }

        $currentsk->delete();

        return redirect()->route('currentsk.index')->with('success', 'SK Official deleted successfully.');
    }

    // Print list of current SK officials
    public function printList()
    {
        $chairpersons = CurrentSk::where('position', 'SK Chairperson')->get();
        $kagawads = CurrentSk::where('position', 'SK Kagawad')->get();

        return view('currentsk.print', compact('chairpersons', 'kagawads'));
    }

    public function markAsWinner(CurrentSK $currentsk)
    {
        try {
            // Promote SK Chairperson or Kagawad
            if ($currentsk->position === 'SK Chairperson') {
                $existingChairperson = \App\Models\Official::where('position', 'SK Chairperson')->first();
                if ($existingChairperson) {
                    $existingChairperson->update(['position' => 'Former SK Chairperson']);
                }

                // Create new SK Chairperson in Officials
                $official = \App\Models\Official::create([
                    'fname' => $currentsk->fname,
                    'middle_initial' => $currentsk->middle_initial,
                    'lname' => $currentsk->lname,
                    'age' => $currentsk->age,
                    'address' => $currentsk->address,
                    'gender' => $currentsk->gender,
                    'birthdate' => $currentsk->birthdate,
                    'position' => 'SK Chairperson',
                    'photo' => $currentsk->photo,
                    'platform' => $currentsk->platform,
                    'credentials' => $currentsk->credentials,
                    'email' => $currentsk->email,
                    'phone' => $currentsk->phone,
                ]);

                // Log the activity
                \App\Models\ActivityLog::log('promoted', $official, "Promoted current SK to SK Chairperson: {$official->fname} {$official->lname}");

                // Transfer credential proofs from current SK
                \App\Models\CredentialProof::where('credentialable_id', $currentsk->id)
                    ->where('credentialable_type', \App\Models\CurrentSK::class)
                    ->update([
                        'credentialable_id' => $official->id,
                        'credentialable_type' => \App\Models\Official::class,
                        'submitted_for_name' => $official->fname . ' ' . ($official->middle_initial ? $official->middle_initial . ' ' : '') . $official->lname,
                        'submitted_for_position' => $official->position,
                        'status' => 'approved',
                        'verified_by' => auth('admin')->id() ?: null,
                        'verification_notes' => 'Auto-approved upon promotion to barangay official',
                        'verified_at' => now(),
                    ]);

                // Transfer projects from current SK
                \App\Models\Project::where('candidate_id', $currentsk->id)
                    ->where('candidate_type', 'App\Models\CurrentSK')
                    ->update([
                        'candidate_id' => $official->id,
                        'candidate_type' => 'App\Models\Official',
                    ]);

                if ($official) {
                    $currentsk->delete();
                }
            }

            // Handle SK Kagawads
            elseif ($currentsk->position == 'SK Kagawad') {
                $currentKagawadsCount = \App\Models\Official::where('position', 'SK Kagawad')->count();
                $maxKagawads = 7;

                // If 7 SK Kagawads already exist, make the oldest former kagawad
                if ($currentKagawadsCount >= $maxKagawads) {
                    $oldestKagawad = \App\Models\Official::where('position', 'SK Kagawad')
                        ->orderBy('created_at', 'asc')
                        ->first();

                    if ($oldestKagawad) {
                        $oldestKagawad->update(['position' => 'Former SK Kagawad']);
                    }
                }

                // Create new SK Kagawad in Officials
                $official = \App\Models\Official::create([
                    'fname' => $currentsk->fname,
                    'middle_initial' => $currentsk->middle_initial,
                    'lname' => $currentsk->lname,
                    'age' => $currentsk->age,
                    'address' => $currentsk->address,
                    'gender' => $currentsk->gender,
                    'birthdate' => $currentsk->birthdate,
                    'position' => 'SK Kagawad',
                    'photo' => $currentsk->photo,
                    'platform' => $currentsk->platform,
                    'credentials' => $currentsk->credentials,
                    'email' => $currentsk->email,
                    'phone' => $currentsk->phone,
                ]);

                // Log the activity
                \App\Models\ActivityLog::log('promoted', $official, "Promoted current SK to SK Kagawad: {$official->fname} {$official->lname}");

                // Transfer credential proofs
                \App\Models\CredentialProof::where('credentialable_id', $currentsk->id)
                    ->where('credentialable_type', \App\Models\CurrentSK::class)
                    ->update([
                        'credentialable_id' => $official->id,
                        'credentialable_type' => \App\Models\Official::class,
                        'submitted_for_name' => $official->fname . ' ' . ($official->middle_initial ? $official->middle_initial . ' ' : '') . $official->lname,
                        'submitted_for_position' => $official->position,
                        'status' => 'approved',
                        'verified_by' => auth('admin')->id() ?: null,
                        'verification_notes' => 'Auto-approved upon promotion to barangay official',
                        'verified_at' => now(),
                    ]);

                // Transfer projects
                \App\Models\Project::where('candidate_id', $currentsk->id)
                    ->where('candidate_type', 'App\Models\CurrentSK')
                    ->update([
                        'candidate_id' => $official->id,
                        'candidate_type' => 'App\Models\Official',
                    ]);

                // Delete the current SK after transferring
                if ($official) {
                    $currentsk->delete();
                }
            }

            return redirect()->route('brgyofficials.index')
                             ->with('success', 'Current SK official promoted to barangay official successfully.');
        } catch (\Exception $e) {
            \Log::error('Mark Official as Winner Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error promoting official: ' . $e->getMessage());
        }
    }
}
