<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $fillable = [
        'name',
        'position',
        'email',
        'phone',
        'department',
        'joining_date',
        'status',
        'image',
        'bio',
    ];

    protected $casts = [
        'joining_date' => 'date',
    ];
}
