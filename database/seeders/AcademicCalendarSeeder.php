<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AcademicCalendar;
use Carbon\Carbon;

class AcademicCalendarSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'title' => 'Tahun Ajaran Baru 2025/2026',
                'description' => 'Dimulainya tahun ajaran baru',
                'start_date' => Carbon::create(2025, 7, 15),
                'end_date' => Carbon::create(2025, 7, 15),
                'category' => 'event',
                'color' => '#1fc07a',
                'is_active' => true
            ],
            [
                'title' => 'Penerimaan Peserta Didik Baru (PPDB)',
                'description' => 'Pendaftaran siswa baru tahun ajaran 2026/2027',
                'start_date' => Carbon::create(2026, 1, 10),
                'end_date' => Carbon::create(2026, 2, 28),
                'category' => 'registration',
                'color' => '#17a2b8',
                'is_active' => true
            ],
            [
                'title' => 'Ujian Tengah Semester Ganjil',
                'description' => 'Pelaksanaan UTS semester ganjil',
                'start_date' => Carbon::create(2025, 10, 1),
                'end_date' => Carbon::create(2025, 10, 10),
                'category' => 'exam',
                'color' => '#ffc107',
                'is_active' => true
            ],
            [
                'title' => 'Ujian Akhir Semester Ganjil',
                'description' => 'Pelaksanaan UAS semester ganjil',
                'start_date' => Carbon::create(2025, 12, 1),
                'end_date' => Carbon::create(2025, 12, 15),
                'category' => 'exam',
                'color' => '#ffc107',
                'is_active' => true
            ],
            [
                'title' => 'Libur Semester Ganjil',
                'description' => 'Libur akhir semester ganjil',
                'start_date' => Carbon::create(2025, 12, 20),
                'end_date' => Carbon::create(2026, 1, 5),
                'category' => 'holiday',
                'color' => '#dc3545',
                'is_active' => true
            ],
            [
                'title' => 'Ujian Tengah Semester Genap',
                'description' => 'Pelaksanaan UTS semester genap',
                'start_date' => Carbon::create(2026, 3, 15),
                'end_date' => Carbon::create(2026, 3, 25),
                'category' => 'exam',
                'color' => '#ffc107',
                'is_active' => true
            ],
            [
                'title' => 'Ujian Akhir Semester Genap',
                'description' => 'Pelaksanaan UAS semester genap',
                'start_date' => Carbon::create(2026, 6, 1),
                'end_date' => Carbon::create(2026, 6, 15),
                'category' => 'exam',
                'color' => '#ffc107',
                'is_active' => true
            ],
            [
                'title' => 'Libur Semester Genap',
                'description' => 'Libur akhir tahun ajaran',
                'start_date' => Carbon::create(2026, 6, 20),
                'end_date' => Carbon::create(2026, 7, 10),
                'category' => 'holiday',
                'color' => '#dc3545',
                'is_active' => true
            ]
        ];

        foreach ($events as $event) {
            AcademicCalendar::create($event);
        }
    }
}
