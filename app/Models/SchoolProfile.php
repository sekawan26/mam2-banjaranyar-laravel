<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolProfile extends Model
{
    protected $fillable = [
        'name',
        'tagline',
        'vision',
        'mission',
        'history',
        'address',
        'phone',
        'email',
        'logo_url',
        'hero_image',
        'facebook_url',
        'instagram_url',
        'youtube_url',
    ];

    public static function current(): self
    {
        return static::query()->firstOrCreate(
            ['id' => 1],
            [
                'name' => 'MAM 2 Banjaranyar',
                'tagline' => 'Berakhlak Mulia, Berprestasi, dan Berwawasan Global',
                'vision' => 'Terwujudnya generasi muslim yang berakhlak mulia, cerdas, terampil, dan kompetitif di era global.',
                'mission' => "1. Menyelenggarakan pendidikan Islam yang berkualitas.\n2. Membentuk peserta didik yang berakhlakul karimah.\n3. Mengembangkan potensi akademik dan non-akademik.\n4. Membekali peserta didik dengan ilmu pengetahuan dan teknologi.\n5. Menanamkan nilai-nilai kemuhammadiyahan.",
                'history' => 'MAM 2 Banjaranyar (Madrasah Aliyah Muhammadiyah 2 Banjaranyar) adalah lembaga pendidikan Islam tingkat menengah atas yang berkomitmen mencetak generasi muslim yang berakhlakul karimah, cerdas, dan kompetitif.',
                'address' => 'Jl. Raya Banjaranyar, Kecamatan Banjaranyar',
                'phone' => '(0265) 123-4567',
                'email' => 'info@mam2banjaranyar.sch.id',
            ]
        );
    }
}
