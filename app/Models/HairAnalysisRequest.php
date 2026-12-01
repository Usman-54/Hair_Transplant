<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HairAnalysisRequest extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'country',
        'gender',
        'hair_loss_duration',
        'hair_loss_areas',
        'previous_transplant',
        'contact_method',
        'consent_given',
        'consented_at',
        'consent_version',
        'status',
        'admin_notes',
        'treatment_interest',
        'message',
    ];

    protected function casts(): array
    {
        return [
            'hair_loss_areas' => 'array',
            'previous_transplant' => 'boolean',
            'consent_given' => 'boolean',
            'consented_at' => 'datetime',
        ];
    }

    public function photos(): HasMany
    {
        return $this->hasMany(HairAnalysisPhoto::class);
    }
    public function appointments()
    {
        return $this->hasMany(
            PatientAppointment::class,
            'hair_analysis_request_id'
        );
    }
}
