<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    public function patientProfile(): HasOne
{
    return $this->hasOne(PatientProfile::class);
}
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function treatmentPlans()
{
    return $this->hasMany(
        \App\Models\PatientTreatmentPlan::class,
        'user_id'
    );
}

public function assignedTreatmentPlans()
{
    return $this->hasMany(
        \App\Models\PatientTreatmentPlan::class,
        'doctor_id'
    );
}
}
