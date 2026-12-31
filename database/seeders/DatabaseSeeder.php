<?php

namespace Database\Seeders;

use App\Models\Club;
use App\Models\ClubEvent;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Password admin diambil dari .env agar tidak ikut ke GitHub
        $password = env('ADMIN_PASSWORD');
        if (! $password) {
            throw new RuntimeException('Isi ADMIN_PASSWORD di .env sebelum menjalankan seeder.');
        }

        User::updateOrCreate(['email' => env('ADMIN_EMAIL', 'admin@kampus.test')], [
            'name' => 'Admin Kemahasiswaan',
            'password' => Hash::make($password),
        ])->forceFill(['is_admin' => true])->save();

        $clubs = [
            ['Robotika', 'Keilmuan', 'Riset dan lomba robot.'],
            ['Futsal', 'Olahraga', 'Latihan rutin dan turnamen antarkampus.'],
            ['Paduan Suara', 'Seni', 'Vokal grup untuk acara kampus dan lomba.'],
            ['Kerohanian Islam', 'Kerohanian', 'Kajian dan kegiatan keagamaan mahasiswa.'],
            ['Relawan Sosial', 'Sosial', 'Bakti sosial dan tanggap bencana.'],
        ];

        foreach ($clubs as $i => [$name, $category, $description]) {
            $club = Club::updateOrCreate(['slug' => Str::slug($name)], [
                'name' => $name, 'category' => $category, 'description' => $description,
                'schedule' => 'Setiap Sabtu, 09.00 WITA',
            ]);

            ClubEvent::updateOrCreate(['club_id' => $club->id, 'title' => 'Open Recruitment '.$name], [
                'location' => 'Gedung Kemahasiswaan',
                'starts_at' => now()->addWeeks($i + 1)->setTime(9, 0),
            ]);
        }

        Post::updateOrCreate(['title' => 'Pendaftaran anggota UKM dibuka'], [
            'type' => 'pengumuman', 'body' => 'Mahasiswa baru dapat mendaftar ke UKM pilihan.', 'published_at' => now(),
        ]);
        Post::updateOrCreate(['title' => 'Pekan Kreativitas Mahasiswa'], [
            'type' => 'berita', 'body' => 'Seluruh UKM menampilkan karya selama tiga hari.', 'published_at' => now(),
        ]);
    }
}
