<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Announcement;
use Carbon\Carbon;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $announcements = [
            [
                'title' => 'Penerimaan Peserta Didik Baru 2026',
                'excerpt' => 'PPDB dibuka. Pendaftaran dapat dilakukan secara online melalui website sekolah.',
                'content' => 'Dengan ini kami informasikan bahwa Penerimaan Peserta Didik Baru (PPDB) untuk tahun ajaran 2026/2027 telah dibuka. Pendaftaran dapat dilakukan secara online melalui website sekolah mulai tanggal 10 Januari 2026 sampai dengan 28 Februari 2026. Untuk informasi lebih lanjut, silakan hubungi panitia PPDB.',
                'date' => Carbon::create(2025, 10, 29),
                'author' => 'Admin',
                'is_published' => true
            ],
            [
                'title' => 'Libur Semester Ganjil',
                'excerpt' => 'Sekolah akan libur semester mulai tanggal 20 Desember 2025 sampai 4 Januari 2026.',
                'content' => 'Kepada seluruh siswa dan orang tua/wali, kami informasikan bahwa sekolah akan memasuki masa libur semester ganjil mulai tanggal 20 Desember 2025 sampai dengan 4 Januari 2026. Kegiatan belajar mengajar akan dimulai kembali pada tanggal 5 Januari 2026. Selamat berlibur dan selamat tahun baru!',
                'date' => Carbon::create(2025, 12, 20),
                'author' => 'Admin',
                'is_published' => true
            ],
            [
                'title' => 'Pelaksanaan Ujian Tengah Semester',
                'excerpt' => 'UTS semester genap akan dilaksanakan pada tanggal 15-25 Maret 2026.',
                'content' => 'Kepada seluruh siswa, kami informasikan bahwa Ujian Tengah Semester (UTS) semester genap akan dilaksanakan pada tanggal 15 sampai dengan 25 Maret 2026. Harap mempersiapkan diri dengan baik dan membawa perlengkapan ujian yang diperlukan. Jadwal ujian akan diumumkan lebih lanjut oleh wali kelas masing-masing.',
                'date' => Carbon::create(2026, 3, 1),
                'author' => 'Admin',
                'is_published' => true
            ],
            [
                'title' => 'Kegiatan Ekstrakurikuler Semester Genap',
                'excerpt' => 'Pendaftaran ekstrakurikuler semester genap dibuka mulai 10 Januari 2026.',
                'content' => 'Pendaftaran kegiatan ekstrakurikuler untuk semester genap tahun ajaran 2025/2026 telah dibuka. Siswa dapat mendaftar mulai tanggal 10 Januari 2026 melalui wali kelas masing-masing. Tersedia berbagai pilihan ekstrakurikuler seperti Pramuka, Olahraga, Seni, dan lainnya.',
                'date' => Carbon::create(2026, 1, 5),
                'author' => 'Admin',
                'is_published' => true
            ],
            [
                'title' => 'Peringatan Hari Pendidikan Nasional',
                'excerpt' => 'Upacara peringatan Hardiknas akan dilaksanakan pada 2 Mei 2026.',
                'content' => 'Dalam rangka memperingati Hari Pendidikan Nasional, sekolah akan mengadakan upacara bendera pada tanggal 2 Mei 2026 pukul 07.00 WIB. Seluruh siswa diwajibkan mengikuti upacara dengan mengenakan seragam lengkap dan atribut upacara.',
                'date' => Carbon::create(2026, 4, 25),
                'author' => 'Admin',
                'is_published' => true
            ]
        ];

        foreach ($announcements as $announcement) {
            Announcement::create($announcement);
        }
    }
}
