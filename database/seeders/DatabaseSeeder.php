<?php

namespace Database\Seeders;

use App\Models\GalleryItem;
use App\Models\News;
use App\Models\Program;
use App\Models\SchoolProfile;
use App\Models\Staff;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@mam2banjaranyar.sch.id'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin123'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        SchoolProfile::current();

        $programs = [
            ['name' => 'Program MIPA', 'icon' => '🔬', 'description' => 'Fokus pada Matematika, Fisika, Kimia, dan Biologi untuk mempersiapkan siswa ke perguruan tinggi bidang sains dan teknologi.'],
            ['name' => 'Program IPS', 'icon' => '🌏', 'description' => 'Mendalami Ekonomi, Geografi, Sosiologi, dan Sejarah untuk calon pemimpin dan profesional di bidang sosial.'],
            ['name' => 'Tahfidz Al-Quran', 'icon' => '📖', 'description' => 'Program unggulan menghafal Al-Quran dengan target minimal 5 juz selama masa pendidikan.'],
            ['name' => 'Ekstrakurikuler', 'icon' => '⚽', 'description' => 'Pramuka, Tapak Suci, HW, Rohis, Sains Club, Olahraga, Seni, dan Bahasa untuk pengembangan diri.'],
        ];
        foreach ($programs as $i => $p) {
            Program::updateOrCreate(['name' => $p['name']], array_merge($p, ['order' => $i]));
        }

        $teachers = [
            ['nip' => '196501011990031001', 'name' => 'Drs. H. Ahmad Syafii, M.Pd.', 'position' => 'Kepala Madrasah', 'subject' => 'Pendidikan Agama Islam'],
            ['nip' => '197003151995032002', 'name' => 'Dra. Hj. Siti Aisyah, M.Pd.', 'position' => 'Wakil Kepala Kurikulum', 'subject' => 'Matematika'],
            ['nip' => '197508122000121003', 'name' => 'Muhammad Fauzi, S.Pd.', 'position' => 'Wakil Kepala Kesiswaan', 'subject' => 'Fisika'],
            ['nip' => '198003252005042004', 'name' => 'Nur Hidayati, S.Pd.', 'position' => 'Guru', 'subject' => 'Bahasa Indonesia'],
            ['nip' => '198506152010011005', 'name' => 'Rahmat Hidayat, S.Pd.', 'position' => 'Guru', 'subject' => 'Bahasa Inggris'],
            ['nip' => '198812202013042006', 'name' => 'Fatimah Az-Zahra, S.Pd.', 'position' => 'Guru', 'subject' => 'Biologi'],
        ];
        foreach ($teachers as $i => $t) {
            Teacher::updateOrCreate(['nip' => $t['nip']], array_merge($t, ['order' => $i]));
        }

        $staff = [
            ['nip' => 'K-001', 'name' => 'Budi Santoso', 'position' => 'Kepala Tata Usaha'],
            ['nip' => 'K-002', 'name' => 'Dewi Lestari', 'position' => 'Bendahara'],
            ['nip' => 'K-003', 'name' => 'Agus Priyanto', 'position' => 'Staff Perpustakaan'],
            ['nip' => 'K-004', 'name' => 'Rina Wulandari', 'position' => 'Staff Tata Usaha'],
        ];
        foreach ($staff as $i => $s) {
            Staff::updateOrCreate(['nip' => $s['nip']], array_merge($s, ['order' => $i]));
        }

        $subjects = [
            ['code' => 'MAT', 'name' => 'Matematika', 'grade' => 'SEMUA'],
            ['code' => 'BIN', 'name' => 'Bahasa Indonesia', 'grade' => 'SEMUA'],
            ['code' => 'BIG', 'name' => 'Bahasa Inggris', 'grade' => 'SEMUA'],
            ['code' => 'FIS', 'name' => 'Fisika', 'grade' => 'SEMUA'],
            ['code' => 'KIM', 'name' => 'Kimia', 'grade' => 'SEMUA'],
            ['code' => 'BIO', 'name' => 'Biologi', 'grade' => 'SEMUA'],
            ['code' => 'EKO', 'name' => 'Ekonomi', 'grade' => 'SEMUA'],
            ['code' => 'GEO', 'name' => 'Geografi', 'grade' => 'SEMUA'],
            ['code' => 'SOS', 'name' => 'Sosiologi', 'grade' => 'SEMUA'],
            ['code' => 'SEJ', 'name' => 'Sejarah', 'grade' => 'SEMUA'],
            ['code' => 'PAI', 'name' => 'Pendidikan Agama Islam', 'grade' => 'SEMUA'],
            ['code' => 'PKN', 'name' => 'Pendidikan Kewarganegaraan', 'grade' => 'SEMUA'],
            ['code' => 'PJOK', 'name' => 'Pendidikan Jasmani & Kesehatan', 'grade' => 'SEMUA'],
            ['code' => 'SBK', 'name' => 'Seni Budaya', 'grade' => 'SEMUA'],
            ['code' => 'BAR', 'name' => 'Bahasa Arab', 'grade' => 'SEMUA'],
        ];
        foreach ($subjects as $s) {
            Subject::updateOrCreate(['code' => $s['code']], $s);
        }

        $students = [
            ['nis' => '2025001', 'name' => 'Ahmad Faisal', 'gender' => 'L', 'class_name' => 'X MIPA 1', 'status' => 'AKTIF'],
            ['nis' => '2025002', 'name' => 'Aisyah Putri', 'gender' => 'P', 'class_name' => 'X MIPA 1', 'status' => 'AKTIF'],
            ['nis' => '2024010', 'name' => 'Budi Setiawan', 'gender' => 'L', 'class_name' => 'XI IPS 1', 'status' => 'AKTIF'],
            ['nis' => '2023020', 'name' => 'Citra Dewi', 'gender' => 'P', 'class_name' => 'XII MIPA 1', 'status' => 'AKTIF'],
        ];
        foreach ($students as $s) {
            Student::updateOrCreate(['nis' => $s['nis']], $s);
        }

        $news = [
            [
                'title' => 'Selamat Datang di Website Resmi MAM 2 Banjaranyar',
                'slug' => 'selamat-datang',
                'excerpt' => 'Portal resmi Madrasah Aliyah Muhammadiyah 2 Banjaranyar telah diluncurkan untuk memudahkan akses informasi.',
                'content' => '<p>Alhamdulillah, website resmi MAM 2 Banjaranyar telah resmi diluncurkan. Portal ini menjadi pusat informasi seputar kegiatan madrasah, pendaftaran siswa baru (PPDB), berita terbaru, dan prestasi peserta didik.</p>',
            ],
            [
                'title' => 'PPDB Tahun Ajaran Baru Telah Dibuka',
                'slug' => 'ppdb-tahun-ajaran-baru',
                'excerpt' => 'Pendaftaran Peserta Didik Baru MAM 2 Banjaranyar kini dibuka secara online melalui website resmi madrasah.',
                'content' => '<p>MAM 2 Banjaranyar membuka Pendaftaran Peserta Didik Baru (PPDB) tahun ajaran baru. Silakan mengisi formulir pendaftaran online pada menu PPDB.</p>',
            ],
            [
                'title' => 'Prestasi Siswa MAM 2 Banjaranyar di Olimpiade Sains',
                'slug' => 'prestasi-olimpiade-sains',
                'excerpt' => 'Siswa MAM 2 Banjaranyar berhasil meraih medali perunggu di Olimpiade Sains tingkat kabupaten.',
                'content' => '<p>Kami bangga mengumumkan bahwa siswa kami berhasil meraih prestasi membanggakan di Olimpiade Sains tingkat kabupaten. Selamat kepada peserta dan pembimbing!</p>',
            ],
        ];
        foreach ($news as $n) {
            News::updateOrCreate(
                ['slug' => $n['slug']],
                array_merge($n, ['published' => true, 'published_at' => now()])
            );
        }

        $gallery = [
            ['title' => 'Upacara Bendera', 'image_url' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=800', 'caption' => 'Upacara bendera setiap hari Senin'],
            ['title' => 'Kegiatan Belajar', 'image_url' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=800', 'caption' => 'Suasana kegiatan belajar di kelas'],
            ['title' => 'Laboratorium IPA', 'image_url' => 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=800', 'caption' => 'Praktikum di laboratorium IPA'],
            ['title' => 'Masjid Madrasah', 'image_url' => 'https://images.unsplash.com/photo-1564769625392-651b2c4f0d74?w=800', 'caption' => 'Kegiatan keagamaan di masjid madrasah'],
        ];
        foreach ($gallery as $g) {
            GalleryItem::updateOrCreate(['title' => $g['title']], $g);
        }

        $this->command->info('Seeder selesai. Admin: admin@mam2banjaranyar.sch.id / admin123');
    }
}
