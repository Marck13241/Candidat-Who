<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    protected $table = 'feedbacks';

    protected $fillable = [
        'user_id',
        'user_ip',
        'contact_email',
        'feedbackable_type',
        'feedbackable_id',
        'subject',
        'message',
        'rating',
        'poll_option_id',
        'verified',
    ];

    // Polymorphic parent
    public function feedbackable()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pollOption()
    {
        return $this->belongsTo(\App\Models\PollOption::class, 'poll_option_id');
    }

    public function getFeedbackableNameAttribute()
    {
        if (!$this->feedbackable) {
            // Check if it's a soft-deleted official
            if ($this->feedbackable_type === \App\Models\Official::class) {
                $official = \App\Models\Official::withTrashed()->find($this->feedbackable_id);
                if ($official) {
                    return 'former official ' . trim($official->fname . ' ' .
                        ($official->middle_initial ?? '') . ' ' .
                        $official->lname);
                }
            }
            return 'N/A';
        }

        if ($this->feedbackable instanceof \App\Models\Candidate) {
            return $this->feedbackable->name ?? $this->feedbackable->official_name ?? 'N/A';
        }

        if ($this->feedbackable instanceof \App\Models\RunningOfficial ||
            $this->feedbackable instanceof \App\Models\Official ||
            $this->feedbackable instanceof \App\Models\CurrentSK ||
            $this->feedbackable instanceof \App\Models\RunningSK) {
            return trim($this->feedbackable->fname . ' ' .
                ($this->feedbackable->middle_initial ?? '') . ' ' .
                $this->feedbackable->lname);
        }

        return 'N/A';
    }
}
