<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admission extends Model
{
    public const STATUS_PENDING = 'MENUNGGU';

    public const STATUS_ACCEPTED = 'DITERIMA';

    public const STATUS_REJECTED = 'DITOLAK';

    public const STATUSES = [
        self::STATUS_PENDING => 'Menunggu',
        self::STATUS_ACCEPTED => 'Diterima',
        self::STATUS_REJECTED => 'Ditolak',
    ];

    protected $fillable = [
        'registration_no',
        'full_name',
        'gender',
        'birth_place',
        'birth_date',
        'address',
        'phone',
        'email',
        'previous_school',
        'parent_name',
        'parent_phone',
        'program_choice',
        'notes',
        'status',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public static function generateRegistrationNo(): string
    {
        return sprintf('PPDB-%d-%s', now()->year, strtoupper(substr(bin2hex(random_bytes(4)), 0, 6)));
    }
}
