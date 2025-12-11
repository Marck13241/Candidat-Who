<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CurrentSk extends Model
{
    use HasFactory;

    protected $table = 'current_sks';

    protected $fillable = [
        'fname',
        'middle_initial',
        'lname',
        'position',
        'age',
        'address',
        'gender',
        'birthdate',
        'photo',
        'platform',
        'credentials',
        'email',
        'phone',
    ];

    // Automatically cast JSON fields to arrays
    protected $casts = [
        'platform' => 'array',
        'credentials' => 'array',
        'birthdate' => 'datetime',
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

    // Relation with feedback
    public function feedbacks()
    {
        return $this->morphMany(Feedback::class, 'feedbackable');
    }

    // Relation with credential proofs
    public function credentialProofs()
    {
        return $this->morphMany(CredentialProof::class, 'credentialable');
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

    // Check if official has approved credentials
    public function hasApprovedCredentials()
    {
        return $this->approvedCredentialProofs()->exists();
    }

    // Check if the official is verified (all credential proofs are approved)
    public function isVerified()
    {
        $totalProofs = $this->credentialProofs()->count();
        $approvedProofs = $this->credentialProofs()->where('status', 'approved')->count();

        // If no proofs exist, consider as not verified
        if ($totalProofs === 0) {
            return false;
        }

        // If all proofs are approved, consider as verified
        return $totalProofs === $approvedProofs;
    }

    // Credential status message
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

    // Check if the official has credentials
    public function hasCredentials()
    {
        return !empty($this->credentials);
    }

    public function hasMatchingProofs()
    {
        if (empty($this->credentials)) {
            return $this->credentialProofs()->count() == 0;
        }
        return count($this->credentials) == $this->credentialProofs()->count();
    }

    // Projects relation
    public function projects()
    {
        return $this->morphMany(\App\Models\Project::class, 'candidate');
    }
}
