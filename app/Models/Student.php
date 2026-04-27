<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'nis',
        'name',
        'gender',
        'birth_date',
        'class_name',
        'address',
        'parent_name',
        'phone',
        'photo',
        'status',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];
}
