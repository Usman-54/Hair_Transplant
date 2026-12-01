<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientTreatmentPlan extends Model
{
    protected $fillable = [
        'user_id',
        'doctor_id',
        'treatment_type',
        'technique',
        'estimated_grafts',
        'treatment_date',
        'treatment_goals',
        'donor_area_assessment',
        'clinical_notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'treatment_date' => 'date',
            'estimated_grafts' => 'integer',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }
}
