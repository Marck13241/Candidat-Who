<?php

namespace App\Http\Controllers;

use App\Models\Official;
use App\Models\CredentialProof;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BrgyOfficialController extends Controller
{
    // LIST: /brgyofficials  (name: brgyofficials.index)
    public function index()
    {
        $captain  = Official::with('feedbacks', 'credentialProofs')->where('position', 'Barangay Captain')->first();
        $kagawads = Official::with('feedbacks', 'credentialProofs')->where('position', 'Barangay Kagawad')->get();

        $officials = Official::with('feedbacks', 'credentialProofs')->orderBy('position')->get();

        // Check authentication
        if (auth('admin')->check()) {
            return view('brgyofficials.index', compact('captain', 'kagawads', 'officials'));
        } elseif (auth('web')->check()) {
            return view('brgyofficials.user', compact('captain', 'kagawads', 'officials'));
        } else {
            return view('brgyofficials.public', compact('captain', 'kagawads', 'officials'));
        }
    }

    // SHOW CREATE FORM: /brgyofficials/create
    public function create()
    {
        return view('brgyofficials.create');
    }

    // STORE NEW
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
            'email' => 'required|email|unique:officials,email',
            'phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|max:2048',
            'proofs.*.title' => 'required|string|max:255',
            'proofs.*.type' => 'required|in:educational_certificate,government_id,professional_license,birth_certificate,police_clearance,barangay_clearance,voters_id,tax_identification,other',
            'proofs.*.document' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
            'proofs.*.description' => 'nullable|string|max:1000',
        ]);

        // Handle photo
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('officials/photos', 'public');
        }

        // Encode platform & credentials arrays as JSON
        $validated['platform'] = !empty($request->platform) ? array_filter($request->platform) : null;
        $validated['credentials'] = !empty($request->credentials) ? array_filter($request->credentials) : null;

        // Create official
        $official = Official::create($validated);

        // Log the activity
        ActivityLog::log('created', $official, "Added new barangay official: {$official->fname} {$official->lname} ({$official->position})");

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

        // Check if credentials are added and provide feedback
        if (!$official->hasMatchingProofs()) {
            $credentialsCount = count($validated['credentials'] ?? []);
            $proofsCount = $official->credentialProofs()->count();
            if ($proofsCount == 0) {
                return redirect()
                    ->back()
                    ->with('warning', 'Credentials have been added. Please add credential proofs to match the number of credentials.');
            } else {
                return redirect()
                    ->back()
                    ->with('info', "Official saved successfully. You have $credentialsCount credentials and $proofsCount proofs. You can add more proofs later.");
            }
        }

        return redirect()->route('admin.brgyofficials.index')
                         ->with('success', 'Official and credential proofs saved successfully!');
    }

    public function show($id)
    {
        $official = Official::with('feedbacks', 'credentialProofs', 'projects')->findOrFail($id);
        return view('brgyofficials.show', compact('official'));
    }

    // SHOW EDIT FORM
    public function edit(Official $brgyofficial)
    {
        $brgyofficial->load('credentialProofs');
        \Log::info("BrgyOfficialController edit: Official ID {$brgyofficial->id}, Credential Proofs Count: " . $brgyofficial->credentialProofs->count());
        foreach ($brgyofficial->credentialProofs as $proof) {
            \Log::info("Proof ID: {$proof->id}, Title: {$proof->title}, Status: {$proof->status}, Credentialable Type: {$proof->credentialable_type}, Credentialable ID: {$proof->credentialable_id}");
        }
        return view('brgyofficials.edit', ['official' => $brgyofficial]);
    }

    // UPDATE
    public function update(Request $request, Official $brgyofficial)
    {
        // 1. Validate basic fields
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

        // 2. Handle photo upload
        // 3. Handle photo upload
        if ($request->hasFile('photo')) {
            if ($brgyofficial->photo && Storage::disk('public')->exists($brgyofficial->photo)) {
                Storage::disk('public')->delete($brgyofficial->photo);
            }
            $data['photo'] = $request->file('photo')->store('officials/photos', 'public');
        }

        // 4. Encode platform & credentials arrays
        $data['platform'] = !empty($request->platform) ? array_filter($request->platform) : null;
        $data['credentials'] = !empty($request->credentials) ? array_filter($request->credentials) : null;

        // Log the update activity
        ActivityLog::log('updated', $brgyofficial, "Updated barangay official: {$brgyofficial->fname} {$brgyofficial->lname} ({$brgyofficial->position})");

        // 6. Update official
        $brgyofficial->update($data);

        // 6. Handle credential proofs
        if ($request->has('proofs')) {
            foreach ($request->proofs as $index => $proof) {
                if ($request->file("proofs.$index.document")) {
                    $filePath = $request->file("proofs.$index.document")->store('credential_proofs', 'public');
                    $brgyofficial->credentialProofs()->create([
                        'title' => $proof['title'],
                        'credential_type' => $proof['type'],
                        'description' => $proof['description'] ?? null,
                        'document_path' => $filePath,
                        'status' => 'pending',
                    ]);
                }
            }
        }

        return redirect()
            ->route('admin.brgyofficials.index')
            ->with('success', 'Official updated successfully.');
    }

    // DELETE
    public function destroy(Official $brgyofficial)
    {
        // Log the activity before deletion
        ActivityLog::log('deleted', $brgyofficial, "Deleted barangay official: {$brgyofficial->fname} {$brgyofficial->lname} ({$brgyofficial->position})");

        if ($brgyofficial->photo) {
            Storage::disk('public')->delete($brgyofficial->photo);
        }

        $brgyofficial->delete(); // Hard delete

        return redirect()->route('admin.brgyofficials.index')->with('success', 'Official deleted successfully.');
    }

    // Print list of officials
    public function printList()
    {
        $captain  = Official::where('position', 'Barangay Captain')->first();
        $kagawads = Official::where('position', 'Barangay Kagawad')->get();

        return view('brgyofficials.print', compact('captain', 'kagawads'));
    }

    public function markAsWinner(Official $brgyofficial)
    {
        try {
            // Promote Barangay Captain or Kagawad
            if ($brgyofficial->position === 'Barangay Captain') {
                $existingCaptain = Official::where('position', 'Barangay Captain')->first();
                if ($existingCaptain) {
                    $existingCaptain->update(['position' => 'Former Barangay Captain']); // Mark as former instead of deleting
                }
            } elseif ($brgyofficial->position === 'Barangay Kagawad') {
                $currentKagawadsCount = Official::where('position', 'Barangay Kagawad')->count();
                $maxKagawads = 7;
                if ($currentKagawadsCount >= $maxKagawads) {
                    $oldestKagawad = Official::where('position', 'Barangay Kagawad')
                        ->orderBy('created_at', 'asc')
                        ->first();
                    if ($oldestKagawad) {
                        $oldestKagawad->update(['position' => 'Former Barangay Kagawad']); // Mark as former instead of deleting
                    }
                }
            }

            return redirect()->route('admin.brgyofficials.index')
                             ->with('success', 'Official marked as current.');

        } catch (\Exception $e) {
            \Log::error('Mark Official as Winner Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error promoting official: ' . $e->getMessage());
        }
    }
}
