<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

class RunningOfficial extends Model
{
    use HasFactory;

    protected $fillable = [
        'fname', 'middle_initial', 'lname', 'position', 'age', 'address',
        'gender', 'birthdate', 'platform', 'credentials', 'email', 'phone', 'photo'
    ];

    protected $casts = [
        'platform' => 'array',
        'credentials' => 'array',
        'birthdate' => 'date',
    ];

    // Full name accessor
    public function getFullNameAttribute()
    {
        $mi = $this->middle_initial ? "{$this->middle_initial}. " : '';
        return Str::title("{$this->fname} {$mi}{$this->lname}");
    }

    // Name accessor for compatibility with views expecting 'name'
    public function getNameAttribute()
    {
        $middle = $this->middle_initial ? "{$this->middle_initial}. " : '';
        $name = trim("{$this->fname} {$middle}{$this->lname}");
        return $name ?: 'N/A';
    }

    // Relationship with feedbacks
    public function feedbacks()
    {
        return $this->morphMany(Feedback::class, 'feedbackable');
    }

    // Credential proofs relationship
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
