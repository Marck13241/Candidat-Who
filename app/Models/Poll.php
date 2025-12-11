<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Poll extends Model
{
    protected $fillable = [
        'question',
        'feedbackable_type',
        'feedbackable_id',
    ];

    public function options()
    {
        return $this->hasMany(PollOption::class);
    }

    public function feedbackable()
    {
        return $this->morphTo();
    }

    public function getCandidateNameAttribute()
    {
        return $this->feedbackable
            ? $this->feedbackable->name
            : 'N/A';
    }
}