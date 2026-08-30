<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_name',
        'attendance_start',
        'attendance_end',
        'checkout_start',
        'allowed_latitude',
        'allowed_longitude',
        'allowed_radius',
        'gps_required',
        'timezone',
    ];

    protected function casts(): array
    {
        return [
            'allowed_latitude' => 'float',
            'allowed_longitude' => 'float',
            'allowed_radius' => 'integer',
            'gps_required' => 'boolean',
        ];
    }
}
