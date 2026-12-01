<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientResult extends Model
{
    protected $fillable = [
        'slug',
        'patient_code',
        'title',
        'treatment',
        'graft_count',
        'follow_up_months',
        'before_image',
        'after_image',
        'summary',
        'consent_given',
        'clinically_reviewed',
        'is_published',
    ];

    protected $casts = [
        'graft_count' => 'integer',
        'follow_up_months' => 'integer',
        'consent_given' => 'boolean',
        'clinically_reviewed' => 'boolean',
        'is_published' => 'boolean',
    ];
}
