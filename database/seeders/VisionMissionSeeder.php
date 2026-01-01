<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\VisionMission;

class VisionMissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        VisionMission::create([
            'vision' => 'Mewujudkan insan berprestasi, berkarakter, berbudaya, dan berwawasan lingkungan',
            'mission' => 'Menyelenggarakan pembelajaran yang aktif, kreatif, efektif, dan menyenangkan
Membina peserta didik agar memiliki akhlak mulia dan disiplin tinggi
Meningkatkan kompetensi dan profesionalisme tenaga pendidik
Mengembangkan sarana dan prasarana pendidikan yang memadai
Menjalin kerjasama dengan orang tua dan masyarakat'
        ]);
    }
}
