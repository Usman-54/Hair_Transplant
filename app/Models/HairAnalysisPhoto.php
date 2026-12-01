<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HairAnalysisPhoto extends Model
{
    protected $fillable = [
        'hair_analysis_request_id',
        'file_path',
        'original_filename',
        'mime_type',
        'file_size',
    ];

    public function hairAnalysisRequest(): BelongsTo
    {
        return $this->belongsTo(HairAnalysisRequest::class);
    }
}
