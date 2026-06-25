<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ValidRegistration extends Model
{
    protected $fillable = [
        'registration_number',
        'is_used',
    ];

    protected $casts = [
        'is_used' => 'boolean',
    ];
}
