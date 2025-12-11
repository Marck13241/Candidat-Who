<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Official extends Model
{
    use HasFactory;

    protected $fillable = [
        'fname',
        'middle_initial',
        'lname',
        'gender',
        'birthdate',
        'age',
        'position',
        'email',
        'phone',
        'address',
        'platform',
        'credentials',
        'photo',
        'description'
    ];

    protected $casts = [
        'birthdate'   => 'date',
        'platform'    => 'array',       // cast platform as array
        'credentials' => 'array',       // cast credentials as array
    ];

    // Full name accessor
    public function getFullNameAttribute()
    {
        $fullName = $this->fname;
        if ($this->middle_initial) {
            $fullName .= ' ' . $this->middle_initial;
        }
        $fullName .= ' ' . $this->lname;
        return $fullName;
    }

    // Name accessor for compatibility with views expecting 'name'
    public function getNameAttribute()
    {
        $middle = $this->middle_initial ? "{$this->middle_initial}. " : '';
        $name = trim("{$this->fname} {$middle}{$this->lname}");
        return $name ?: 'N/A';
    }

    // Feedbacks relation
    public function feedbacks()
    {
        return $this->morphMany(Feedback::class, 'feedbackable');
    }

    /**
     * Get the credential proofs for this official.
     */
    public function credentialProofs()
    {
        return $this->morphMany(CredentialProof::class, 'credentialable');
    }

    /**
     * Get approved credential proofs for this official.
     */
    public function approvedCredentialProofs()
    {
        return $this->credentialProofs()->approved();
    }

    /**
     * Get pending credential proofs for this official.
     */
    public function pendingCredentialProofs()
    {
        return $this->credentialProofs()->pending();
    }

    /**
     * Check if official has any approved credential proofs.
     */
    public function hasApprovedCredentials()
    {
        return $this->approvedCredentialProofs()->exists();
    }

    /**
     * Get the credential proof status message for display.
     */
    public function getCredentialStatusMessageAttribute()
    {
        $pendingCount = $this->pendingCredentialProofs()->count();
        $approvedCount = $this->approvedCredentialProofs()->count();

        if ($pendingCount > 0) {
            return "Has {$pendingCount} credential(s) pending verification.";
        } elseif ($approvedCount > 0) {
            return "All credentials verified.";
        } else {
            return "No credentials submitted.";
        }
    }

    // Projects relation
    public function projects()
    {
        return $this->morphMany(\App\Models\Project::class, 'candidate');
    }

    // Queries for approved & pending proofs
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    // Check if the official is verified (all credential proofs are approved and match credentials)
    public function isVerified()
    {
        $credentialsCount = is_array($this->credentials) ? count($this->credentials) : 0;
        $approvedProofs = $this->credentialProofs()->where('status', 'approved')->count();

        // If no credentials, consider as verified (no verification needed)
        if ($credentialsCount === 0) {
            return true;
        }

        // If has credentials, all proofs must be approved and count must match
        return $approvedProofs === $credentialsCount;
    }

    // Check if the official has credentials
    public function hasCredentials()
    {
        return !empty($this->credentials);
    }

    public function hasMatchingProofs()
    {
        $credentials = is_array($this->credentials) ? $this->credentials : (array) $this->credentials;
        if (empty($credentials)) {
            return $this->credentialProofs()->count() == 0;
        }
        return count($credentials) == $this->credentialProofs()->count();
    }
}
