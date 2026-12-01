<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientAppointment extends Model
{
    protected $fillable = [
        'user_id',
        'hair_analysis_request_id',
        'doctor_id',
        'appointment_type',
        'appointment_date',
        'appointment_time',
        'location',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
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

    public function hairAnalysisRequest(): BelongsTo
    {
        return $this->belongsTo(
            HairAnalysisRequest::class,
            'hair_analysis_request_id'
        );
    }
}
