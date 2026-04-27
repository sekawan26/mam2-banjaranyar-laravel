<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Program extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'order',
    ];

    protected static function booted(): void
    {
        static::saving(function (Program $program) {
            if (empty($program->slug)) {
                $program->slug = Str::slug($program->name);
            }
        });
    }
}
