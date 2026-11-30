<?php

namespace Database\Seeders;

use App\Models\Interest;
use App\Models\Major;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    /**
     * Majors master list (docs/DECISIONS.md #2) and interests master list — managed by superadmin,
     * seeded here with real, campus-relevant values rather than "Lorem/Test" placeholders.
     */
    public function run(): void
    {
        $majors = [
            'Teknik Informatika', 'Sistem Informasi', 'Desain Komunikasi Visual',
            'Manajemen', 'Akuntansi', 'Ilmu Komunikasi', 'Teknik Komputer',
        ];

        foreach ($majors as $name) {
            Major::firstOrCreate(['name' => $name]);
        }

        $interests = [
            ['slug' => 'web-development', 'label_id' => 'Pengembangan Web', 'label_en' => 'Web Development'],
            ['slug' => 'data-analysis', 'label_id' => 'Analisis Data', 'label_en' => 'Data Analysis'],
            ['slug' => 'ui-ux-design', 'label_id' => 'Desain UI/UX', 'label_en' => 'UI/UX Design'],
            ['slug' => 'public-speaking', 'label_id' => 'Public Speaking', 'label_en' => 'Public Speaking'],
            ['slug' => 'competitive-programming', 'label_id' => 'Competitive Programming', 'label_en' => 'Competitive Programming'],
            ['slug' => 'entrepreneurship', 'label_id' => 'Kewirausahaan', 'label_en' => 'Entrepreneurship'],
            ['slug' => 'research-writing', 'label_id' => 'Penulisan Riset', 'label_en' => 'Research Writing'],
            ['slug' => 'graphic-design', 'label_id' => 'Desain Grafis', 'label_en' => 'Graphic Design'],
            ['slug' => 'robotics', 'label_id' => 'Robotika', 'label_en' => 'Robotics'],
            ['slug' => 'digital-marketing', 'label_id' => 'Pemasaran Digital', 'label_en' => 'Digital Marketing'],
        ];

        foreach ($interests as $interest) {
            Interest::firstOrCreate(['slug' => $interest['slug']], $interest);
        }
    }
}
