<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\CredentialProof;
use App\Models\Candidate;
use App\Models\Official;
use App\Models\RunningOfficial;
use App\Models\RunningSk;
use App\Models\CurrentSk;
use App\Models\ActivityLog;

class CredentialProofController extends Controller
{
    /**
     * Display a listing of credential proofs for superadmin verification.
     */
    public function index(Request $request)
    {
        // Check if the current admin is a superadmin
        $admin = Auth::guard('admin')->user();
        if (!$admin || !$admin->isSuperAdmin()) {
            return redirect()->route('admin.home')->with('error', 'Only superadmins can access credential proof verification.');
        }

        $status = $request->get('status');
        $showArchived = $request->get('show_archived');

        // ✅ Use the right query depending on archive state
        if ($showArchived === '1') {
            $query = CredentialProof::with(['credentialable', 'verifiedBy'])
                ->whereNotNull('archived_at') // show only archived
                ->latest();
        } else {
            $query = CredentialProof::with(['credentialable', 'verifiedBy'])
                ->whereNull('archived_at') // show only active
                ->latest();
        }

        // ✅ Filter by status if provided
        if ($status && in_array($status, ['pending', 'approved', 'rejected'])) {
            $query->where('status', $status);
        }

        // ✅ Filter by credentialable type/id if provided
        if ($request->has('credentialable_type') && $request->has('credentialable_id')) {
            $typeMap = [
                'candidate' => 'App\\Models\\Candidate',
                'official' => 'App\\Models\\Official',
                'running_official' => \App\Models\RunningOfficial::class,
                'running_sk' => \App\Models\RunningSk::class,
                'current_sk' => \App\Models\CurrentSk::class,
            ];

            $typeKey = $request->credentialable_type;
            if (isset($typeMap[$typeKey])) {
                $query->where('credentialable_type', $typeMap[$typeKey])
                    ->where('credentialable_id', $request->credentialable_id);
            }
        }

        $credentialProofs = $query->paginate(10);

        return view('admin.credential-proofs.index', compact('credentialProofs'));
    }

    /**
     * Show the form for creating a new credential proof.
     */
    public function create(Request $request)
    {
        $credentialableType = $request->get('type');
        $credentialableId = $request->get('id');

        // Validate that the credentialable exists
        if ($credentialableType === 'candidate') {
            $credentialable = Candidate::findOrFail($credentialableId);
        } elseif ($credentialableType === 'official') {
            $credentialable = Official::findOrFail($credentialableId);
        } elseif ($credentialableType === 'running_official') {
            $credentialable = RunningOfficial::findOrFail($credentialableId);
        } elseif ($credentialableType === 'running_sk') {
            $credentialable = RunningSk::findOrFail($credentialableId);
        } elseif ($credentialableType === 'current_sk') {
            $credentialable = CurrentSk::findOrFail($credentialableId);
        } else {
            abort(404, 'Invalid credentialable type');
        }

        return view('admin.credential-proofs.create', compact('credentialable', 'credentialableType', 'credentialableId'));
    }

    /**
     * Store a newly created credential proof.
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'credential_type' => 'required|in:educational_certificate,government_id,professional_license,birth_certificate,police_clearance,barangay_clearance,voters_id,tax_identification,other',
                'document' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120', // 5MB max
                'description' => 'nullable|string|max:1000',
                'credentialable_id' => 'required|integer',
                'credentialable_type' => 'required|in:App\\Models\\Candidate,App\\Models\\Official,' . RunningOfficial::class . ',' . RunningSk::class . ',' . CurrentSk::class,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Validation failed: ' . $e->getMessage()]);
            }
            return redirect()->back()->withErrors($e->errors())->withInput();
        }

        // Handle file upload
        $documentPath = null;
        if ($request->hasFile('document')) {
            $documentPath = $request->file('document')->store('credential_proofs', 'public');
        }

        // Check if the credentialable has credentials (for RunningOfficial, RunningSK, CurrentSK)
        if ($request->credentialable_type === RunningOfficial::class) {
            $runningOfficial = RunningOfficial::find($request->credentialable_id);
            if (!$runningOfficial || !$runningOfficial->hasCredentials()) {
                if ($request->ajax()) {
                    return response()->json(['success' => false, 'message' => 'Cannot create credential proof without credentials. Please add credentials first.']);
                }
                return redirect()->back()->with('error', 'Cannot create credential proof without credentials. Please add credentials first.')->withInput();
            }
        } elseif ($request->credentialable_type === RunningSk::class) {
            $runningSk = RunningSk::find($request->credentialable_id);
            if (!$runningSk || !$runningSk->hasCredentials()) {
                if ($request->ajax()) {
                    return response()->json(['success' => false, 'message' => 'Cannot create credential proof without credentials. Please add credentials first.']);
                }
                return redirect()->back()->with('error', 'Cannot create credential proof without credentials. Please add credentials first.')->withInput();
            }
        } elseif ($request->credentialable_type === CurrentSk::class) {
            $currentSk = CurrentSk::find($request->credentialable_id);
            if (!$currentSk || !$currentSk->hasCredentials()) {
                if ($request->ajax()) {
                    return response()->json(['success' => false, 'message' => 'Cannot create credential proof without credentials. Please add credentials first.']);
                }
                return redirect()->back()->with('error', 'Cannot create credential proof without credentials. Please add credentials first.')->withInput();
            }
        }

        // Check if the current admin is a superadmin
        $admin = Auth::guard('admin')->user();
        $isSuperAdmin = $admin && $admin->isSuperAdmin();

        // Get the credentialable model to extract name and position
        $credentialable = null;
        if ($request->credentialable_type === 'App\\Models\\Candidate') {
            $credentialable = \App\Models\Candidate::find($request->credentialable_id);
        } elseif ($request->credentialable_type === 'App\\Models\\Official') {
            $credentialable = \App\Models\Official::find($request->credentialable_id);
        } elseif ($request->credentialable_type === \App\Models\RunningOfficial::class) {
            $credentialable = \App\Models\RunningOfficial::find($request->credentialable_id);
        } elseif ($request->credentialable_type === \App\Models\RunningSk::class) {
            $credentialable = \App\Models\RunningSk::find($request->credentialable_id);
        } elseif ($request->credentialable_type === \App\Models\CurrentSk::class) {
            $credentialable = \App\Models\CurrentSk::find($request->credentialable_id);
        }

        // Extract name and position for fallback display
        $submittedForName = null;
        $submittedForPosition = null;
        if ($credentialable) {
            $firstName = $credentialable->fname ?? $credentialable->first_name ?? null;
            $lastName = $credentialable->lname ?? $credentialable->last_name ?? null;
            $submittedForName = trim(($firstName ?? '') . ' ' . ($lastName ?? ''));
            $submittedForPosition = $credentialable->position ?? null;
        }

        // Prepare data for creation
        $data = [
            'title' => $request->title,
            'credential_type' => $request->credential_type,
            'document_path' => $documentPath,
            'description' => $request->description,
            'credentialable_id' => $request->credentialable_id,
            'credentialable_type' => $request->credentialable_type,
            'submitted_for_name' => $submittedForName,
            'submitted_for_position' => $submittedForPosition,
        ];

        // If superadmin, auto-approve the credential proof
        if ($isSuperAdmin) {
            $data['status'] = 'approved';
            $data['verified_by'] = $admin->id;
            $data['verified_at'] = now();
            $data['verification_notes'] = 'Auto-approved by superadmin.';
        }

        // Create the credential proof
        CredentialProof::create($data);

        $message = $isSuperAdmin
            ? 'Credential proof submitted and auto-approved successfully.'
            : 'Credential proof submitted successfully and is pending verification.';

        // Check if request is AJAX
        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => $message]);
        }

        // Redirect based on credentialable type
        if ($request->credentialable_type === 'App\\Models\\Candidate') {
            return redirect()->route('candidates.show', $request->credentialable_id)
                           ->with('success', $message);
        } elseif ($request->credentialable_type === RunningOfficial::class) {
            return redirect()->route('admin.runningofficials.show', $request->credentialable_id)
                           ->with('success', $message);
        } elseif ($request->credentialable_type === RunningSk::class) {
            return redirect()->route('admin.runningsk.show', $request->credentialable_id)
                           ->with('success', $message);
        } elseif ($request->credentialable_type === CurrentSk::class) {
            return redirect()->route('admin.currentsk.show', $request->credentialable_id)
                           ->with('success', $message);
        } else {
            return redirect()->route('admin.brgyofficials.show', $request->credentialable_id)
                           ->with('success', $message);
        }
    }

    /**
     * Display the specified credential proof.
     */
    public function show($id)
    {
        // Check if the current admin is a superadmin
        $admin = Auth::guard('admin')->user();
        if (!$admin || !$admin->isSuperAdmin()) {
            return redirect()->route('admin.home')->with('error', 'Only superadmins can access credential proof verification.');
        }

        $credentialProof = CredentialProof::with(['credentialable', 'verifiedBy'])->findOrFail($id);

        return view('admin.credential-proofs.show', compact('credentialProof'));
    }

    /**
     * Show the form for editing the specified credential proof.
     */
    public function edit($id)
    {
        $credentialProof = CredentialProof::findOrFail($id);

        // Check if the credential proof is approved before allowing edit
        if (!$credentialProof->isApproved()) {
            return redirect()->back()->with('error', 'Credential proof must be verified before it can be edited.');
        }

        return view('admin.credential-proofs.edit', compact('credentialProof'));
    }

    /**
     * Update the specified credential proof.
     */
    public function update(Request $request, $id)
    {
        $credentialProof = CredentialProof::findOrFail($id);

        // Check if the credential proof is approved before allowing update
        if (!$credentialProof->isApproved()) {
            return redirect()->back()->with('error', 'Credential proof must be verified before it can be edited.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'credential_type' => 'required|in:educational_certificate,government_id,professional_license,birth_certificate,police_clearance,barangay_clearance,voters_id,tax_identification,other',
            'document' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120', // 5MB max - made optional
            'description' => 'nullable|string|max:1000',
        ]);

        $data = [
            'title' => $request->title,
            'credential_type' => $request->credential_type,
            'description' => $request->description,
        ];

        // Handle file upload if new document is provided
        if ($request->hasFile('document')) {
            // Delete old document
            if ($credentialProof->document_path && Storage::disk('public')->exists($credentialProof->document_path)) {
                Storage::disk('public')->delete($credentialProof->document_path);
            }

            // Store new document
            $data['document_path'] = $request->file('document')->store('credential_proofs', 'public');
        }

        $credentialProof->update($data);

        // Redirect based on credentialable type
        if ($credentialProof->credentialable_type === 'App\\Models\\Candidate') {
            return redirect()->route('candidates.show', $credentialProof->credentialable_id)
                           ->with('success', 'Credential proof updated successfully.');
        } elseif ($credentialProof->credentialable_type === RunningOfficial::class) {
            return redirect()->route('admin.runningofficials.show', $credentialProof->credentialable_id)
                           ->with('success', 'Credential proof updated successfully.');
        } elseif ($credentialProof->credentialable_type === RunningSk::class) {
            return redirect()->route('admin.runningsk.show', $credentialProof->credentialable_id)
                           ->with('success', 'Credential proof updated successfully.');
        } elseif ($credentialProof->credentialable_type === CurrentSk::class) {
            return redirect()->route('admin.currentsk.show', $credentialProof->credentialable_id)
                           ->with('success', 'Credential proof updated successfully.');
        } else {
            return redirect()->route('admin.credential-proofs.show', $credentialProof->id)
                           ->with('success', 'Credential proof updated successfully.');
        }
    }

    /**
     * Archive the specified credential proof.
     */
    public function archive($id)
    {
        $credentialProof = CredentialProof::findOrFail($id);

        // Archive the proof (soft delete equivalent)
        $credentialProof->update(['archived_at' => now()]);

        return redirect()->route('admin.credential-proofs.index')
                        ->with('success', 'Credential proof archived successfully.');
    }

    /**
     * Restore the specified credential proof.
     */
    public function restore($id)
    {
        $credentialProof = CredentialProof::findOrFail($id);

        // Restore the proof
        $credentialProof->update(['archived_at' => null]);

        return redirect()->route('admin.credential-proofs.index')
                        ->with('success', 'Credential proof restored successfully.');
    }

    /**
     * Approve a credential proof (superadmin only).
     */
    public function approve(Request $request, $id)
    {
        $credentialProof = CredentialProof::findOrFail($id);

        // Check if the current admin is a superadmin
        $admin = Auth::guard('admin')->user();
        if (!$admin || !$admin->isSuperAdmin()) {
            return redirect()->back()->with('error', 'Only superadmins can approve credential proofs.');
        }

        $request->validate([
            'verification_notes' => 'nullable|string|max:1000',
        ]);

        $credentialProof->update([
            'status' => 'approved',
            'verified_by' => Auth::guard('admin')->id(),
            'verification_notes' => $request->verification_notes,
            'verified_at' => now(),
        ]);

        // Log the activity
        ActivityLog::log('verified', $credentialProof, "Approved credential proof: {$credentialProof->title} for " . class_basename($credentialProof->credentialable_type) . " #{$credentialProof->credentialable_id}");

        return redirect()->back()->with('success', 'Credential proof approved successfully.');
    }

    /**
     * Reject a credential proof (superadmin only).
     */
    public function reject(Request $request, $id)
    {
        $credentialProof = CredentialProof::findOrFail($id);

        // Check if the current admin is a superadmin
        $admin = Auth::guard('admin')->user();
        if (!$admin || !$admin->isSuperAdmin()) {
            return redirect()->back()->with('error', 'Only superadmins can reject credential proofs.');
        }

        $request->validate([
            'verification_notes' => 'required|string|max:1000',
        ]);

        $credentialProof->update([
            'status' => 'rejected',
            'verified_by' => Auth::guard('admin')->id(),
            'verification_notes' => $request->verification_notes,
            'verified_at' => now(),
        ]);

        // Log the activity
        ActivityLog::log('verified', $credentialProof, "Rejected credential proof: {$credentialProof->title} for " . class_basename($credentialProof->credentialable_type) . " #{$credentialProof->credentialable_id}. Reason: {$request->verification_notes}");

        return redirect()->back()->with('success', 'Credential proof rejected.');
    }

    /**
     * Get credential proofs for a specific candidate/official via AJAX.
     */
    public function getForCredentialable($credentialableId, $credentialableType)
    {
        $credentialProofs = CredentialProof::where('credentialable_id', $credentialableId)
            ->where('credentialable_type', 'App\\Models\\' . ucfirst($credentialableType))
            ->with(['verifiedBy'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($credentialProofs);
    }

    /**
     * Approve the most recent pending credential proof in the system.
     */
    public function approveLatest(Request $request)
    {
        // Find the most recent pending proof in the system
        $latestProof = CredentialProof::where('status', 'pending')
            ->whereNull('archived_at')
            ->latest()
            ->first();

        if (!$latestProof) {
            return redirect()->back()->with('error', 'No pending credential proof found to approve.');
        }

        // Approve the proof
        $latestProof->update([
            'status' => 'approved',
            'verified_by' => Auth::guard('admin')->id(),
            'verification_notes' => 'Auto-approved as no verification required.',
            'verified_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Latest pending credential proof approved successfully.');
    }

    /**
     * Download a credential proof document.
     */
    public function download($id)
    {
        $credentialProof = CredentialProof::findOrFail($id);

        if (!$credentialProof->document_path || !Storage::disk('public')->exists($credentialProof->document_path)) {
            abort(404, 'Document not found');
        }

        return Storage::disk('public')->download($credentialProof->document_path);
    }

    /**
     * Delete a credential proof (superadmin only).
     */
    public function destroy($id)
    {
        $credentialProof = CredentialProof::findOrFail($id);

        // Check if the current admin is a superadmin
        $admin = Auth::guard('admin')->user();
        if (!$admin || !$admin->isSuperAdmin()) {
            return redirect()->back()->with('error', 'Only superadmins can delete credential proofs.');
        }

        // Delete the document if exists
        if ($credentialProof->document_path && Storage::disk('public')->exists($credentialProof->document_path)) {
            Storage::disk('public')->delete($credentialProof->document_path);
        }

        $credentialProof->delete();

        return redirect()->route('admin.credential-proofs.index')->with('success', 'Credential proof deleted successfully.');
    }

    public function bulkArchive(Request $request)
    {
        $ids = explode(',', $request->ids);
        CredentialProof::whereIn('id', $ids)->update(['archived_at' => now()]);
        return redirect()->back()->with('success', 'Selected proofs archived successfully.');
    }

    public function bulkDelete(Request $request)
    {
        $ids = explode(',', $request->ids);
        CredentialProof::whereIn('id', $ids)->delete();
        return redirect()->back()->with('success', 'Selected proofs deleted successfully.');
    }
}
