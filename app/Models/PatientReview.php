<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientReview extends Model
{
    protected $fillable = [
        'display_name',
        'country',
        'treatment',
        'rating',
        'review_text',
        'consent_to_publish',
        'status',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'consent_to_publish' => 'boolean',
            'approved_at' => 'datetime',
        ];
    }
}
