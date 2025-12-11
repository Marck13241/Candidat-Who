<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CredentialProof extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'credential_type',
        'document_path',
        'description',
        'status',
        'verified_by',
        'verification_notes',
        'verified_at',
        'credentialable_id',
        'credentialable_type',
        'submitted_for_name',
        'submitted_for_position',
        'archived_at',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
        'archived_at' => 'datetime',
    ];

    /**
     * Get the owning credentialable model (Candidate or Official).
     */
    public function credentialable()
    {
        return $this->morphTo();
    }

    /**
     * Get the admin who verified this proof.
     */
    public function verifiedBy()
    {
        return $this->belongsTo(Admin::class, 'verified_by');
    }

    /**
     * Check if the credential proof is approved.
     */
    public function isApproved()
    {
        return $this->status === 'approved';
    }

    /**
     * Check if the credential proof is pending.
     */
    public function isPending()
    {
        return $this->status === 'pending';
    }

    /**
     * Check if the credential proof is rejected.
     */
    public function isRejected()
    {
        return $this->status === 'rejected';
    }

    /**
     * Scope to get only active (non-archived) proofs.
     */
    public function scopeActive($query)
    {
        return $query->whereNull('archived_at');
    }

    /**
     * Scope to get only archived proofs.
     */
    public function scopeArchived($query)
    {
        return $query->whereNotNull('archived_at');
    }

    /**
     * Scope to get only non-archived proofs (alias for active).
     */
    public function scopeNotArchived($query)
    {
        return $query->whereNull('archived_at');
    }

    /**
     * Check if the credential proof is archived.
     */
    public function isArchived()
    {
        return !is_null($this->archived_at);
    }

    /**
     * Scope to filter by status.
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Get the credential type label.
     */
    public function getCredentialTypeLabelAttribute()
    {
        $labels = [
            'educational_certificate' => 'Educational Certificate',
            'government_id' => 'Government ID',
            'professional_license' => 'Professional License',
            'birth_certificate' => 'Birth Certificate',
            'police_clearance' => 'Police Clearance',
            'barangay_clearance' => 'Barangay Clearance',
            'voters_id' => 'Voter\'s ID',
            'tax_identification' => 'Tax Identification',
            'other' => 'Other',
        ];

        return $labels[$this->credential_type] ?? ucfirst(str_replace('_', ' ', $this->credential_type));
    }

    /**
     * Get the status label.
     */
    public function getStatusLabelAttribute()
    {
        $labels = [
            'pending' => 'Pending',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
        ];

        return $labels[$this->status] ?? ucfirst($this->status);
    }
}
