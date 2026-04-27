<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = [
        'nip',
        'name',
        'position',
        'subject',
        'photo',
        'bio',
        'email',
        'phone',
        'order',
    ];
}
