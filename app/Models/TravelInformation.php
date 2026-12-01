<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TravelInformation extends Model
{
    protected $table = 'travel_informations';

    protected $fillable = [
        'category',
        'title',
        'description',
        'image',
        'location',
        'contact',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
