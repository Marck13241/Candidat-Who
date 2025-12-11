<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'position', 'other_field1', 'other_field2'];

    // Name accessor for consistency
    public function getNameAttribute($value)
    {
        $name = $value ?? '';
        return trim($name) ?: 'N/A';
    }
}
