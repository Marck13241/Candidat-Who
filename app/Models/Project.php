<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'status',
        'start_date',
        'end_date',
        'progress',
        'candidate_id',
        'candidate_type',
        'verified',
        'images',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'progress' => 'string',
        'verified' => 'boolean',
        'images' => 'array',
    ];

    // Polymorphic relationship to candidate
    public function candidate()
    {
        return $this->morphTo();
    }
}
