<?php

namespace Database\Seeders;

use App\Models\Interest;
use App\Models\Major;
use App\Models\Opportunity;
use App\Models\Resource;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Realistic, fictional pilot data for demos and manual QA (standard §9.1: no "Test User" /
 * "Lorem ipsum" placeholders). Idempotent: keyed by email/title so re-running db:seed never
 * duplicates rows. Not meant for production — this is explicitly demo content, never called
 * from DatabaseSeeder's default run.
 */
class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $majors = Major::pluck('id', 'name');
        $interests = Interest::pluck('id', 'slug');

        $moderator = $this->user('Fadhil Ramadhan', 'fadhil.ramadhan@harborline.test', 'moderator', [
            'major' => 'Teknik Informatika', 'year_of_study' => 4,
        ]);

        $organizerHmti = $this->user('Himpunan Mahasiswa Teknik Informatika', 'hmti@harborline.test', 'organizer');
        $organizerBem = $this->user('BEM Universitas Dinamika', 'bem@harborline.test', 'organizer');

        $members = [
            $this->user('Siti Nurhaliza Putri', 'siti.putri@harborline.test', 'member', [
                'major' => 'Teknik Informatika', 'year_of_study' => 2, 'program_track' => 'xcel_3_1',
                'peer_visible' => true, 'contact_consent' => true, 'contact_method' => 'WA: 0812-3456-7801',
            ], ['web-development', 'competitive-programming']),
            $this->user('Bima Satria Wijaya', 'bima.wijaya@harborline.test', 'member', [
                'major' => 'Sistem Informasi', 'year_of_study' => 3, 'program_track' => 'regular',
                'peer_visible' => true, 'contact_consent' => false,
            ], ['data-analysis', 'digital-marketing']),
            $this->user('Dewi Anggraini', 'dewi.anggraini@harborline.test', 'member', [
                'major' => 'Desain Komunikasi Visual', 'year_of_study' => 1, 'program_track' => 'regular',
                'peer_visible' => true, 'contact_consent' => true, 'contact_method' => 'IG: @dewi.dkv',
            ], ['graphic-design', 'ui-ux-design']),
            $this->user('Muhammad Rizky Ramadhan', 'rizky.ramadhan@harborline.test', 'member', [
                'major' => 'Teknik Informatika', 'year_of_study' => 3, 'program_track' => 'xcel_3_1',
                'peer_visible' => false,
            ], ['web-development', 'robotics']),
            $this->user('Ayu Lestari', 'ayu.lestari@harborline.test', 'member', [
                'major' => 'Manajemen', 'year_of_study' => 2, 'program_track' => 'regular',
                'peer_visible' => true, 'contact_consent' => false,
            ], ['entrepreneurship', 'public-speaking']),
            $this->user('Fajar Nugroho', 'fajar.nugroho@harborline.test', 'member', [
                'major' => 'Teknik Komputer', 'year_of_study' => 4, 'program_track' => 'regular',
                'peer_visible' => true, 'contact_consent' => true, 'contact_method' => 'Email: fajar.n@gmail.com',
            ], ['robotics', 'competitive-programming']),
            $this->user('Intan Permatasari', 'intan.permatasari@harborline.test', 'member', [
                'major' => 'Akuntansi', 'year_of_study' => 1, 'program_track' => 'regular',
                'peer_visible' => false,
            ], ['research-writing']),
            $this->user('Yoga Pratama', 'yoga.pratama@harborline.test', 'member', [
                'major' => 'Ilmu Komunikasi', 'year_of_study' => 2, 'program_track' => 'regular',
                'peer_visible' => true, 'contact_consent' => true, 'contact_method' => 'WA: 0813-9876-5432',
            ], ['public-speaking', 'digital-marketing']),
        ];

        $resources = $this->seedResources($organizerHmti, $organizerBem);

        $this->seedOpportunities($organizerHmti, $organizerBem, $majors, $interests, $resources);
    }

    private function user(string $name, string $email, string $role, array $extra = [], array $interestSlugs = []): User
    {
        $user = User::withTrashed()->firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
                'terms_accepted_at' => now(),
                'terms_version' => config('platform.terms_version', '1'),
                ...$extra,
            ]
        );

        if (! $user->hasRole($role)) {
            $user->assignRole($role);
        }

        if ($interestSlugs !== []) {
            $ids = Interest::whereIn('slug', $interestSlugs)->pluck('id');
            $user->interests()->syncWithoutDetaching($ids);
        }

        return $user;
    }

    private function seedResources(User $hmti, User $bem): array
    {
        $specs = [
            ['title' => 'Panduan Menulis Esai Beasiswa', 'type' => 'link', 'url' => 'https://example.test/panduan-esai-beasiswa', 'added_by' => $hmti],
            ['title' => 'Template CV untuk Lomba dan Beasiswa', 'type' => 'link', 'url' => 'https://example.test/template-cv', 'added_by' => $hmti],
            ['title' => 'Checklist Dokumen Pendaftaran Beasiswa', 'type' => 'note', 'body' => 'KTM, transkrip nilai terbaru, surat rekomendasi dosen, dan sertifikat pendukung (jika ada).', 'added_by' => $bem],
            ['title' => 'Kumpulan Soal Latihan Competitive Programming', 'type' => 'link', 'url' => 'https://example.test/soal-cp', 'added_by' => $hmti],
            ['title' => 'Video Tutorial Dasar Algoritma', 'type' => 'link', 'url' => 'https://example.test/tutorial-algoritma', 'added_by' => $hmti],
            ['title' => 'Panduan Presentasi Pitching Bisnis', 'type' => 'note', 'body' => 'Fokus pada masalah yang dipecahkan, model bisnis, dan proyeksi dampak. Maksimal 10 slide untuk babak awal.', 'added_by' => $bem],
            ['title' => 'Contoh Proposal Lomba Inovasi Mahasiswa', 'type' => 'link', 'url' => 'https://example.test/contoh-proposal', 'added_by' => $bem],
            ['title' => 'Daftar Beasiswa Luar Negeri Terpercaya', 'type' => 'link', 'url' => 'https://example.test/beasiswa-luar-negeri', 'added_by' => $hmti],
            ['title' => 'Tips Wawancara Beasiswa', 'type' => 'note', 'body' => 'Latih jawaban untuk "mengapa Anda layak menerima beasiswa ini" dengan contoh konkret dari pengalaman Anda.', 'added_by' => $bem],
            ['title' => 'Panduan Desain Poster Kompetisi', 'type' => 'link', 'url' => 'https://example.test/panduan-poster', 'added_by' => $hmti],
            ['title' => 'Rekaman Webinar Karier IT 2026', 'type' => 'link', 'url' => 'https://example.test/webinar-karier-it', 'added_by' => $bem],
        ];

        $resources = [];
        foreach ($specs as $spec) {
            $addedBy = $spec['added_by'];
            unset($spec['added_by']);

            $resources[] = Resource::firstOrCreate(
                ['title' => $spec['title']],
                [...$spec, 'status' => 'published', 'added_by_id' => $addedBy->id]
            );
        }

        return $resources;
    }

    private function seedOpportunities(User $hmti, User $bem, $majors, $interests, array $resources): void
    {
        $now = now();

        $specs = [
            // Published, varied deadlines
            ['title' => 'Beasiswa Unggulan Kemdikbud 2026', 'category' => 'scholarship', 'deadline_at' => $now->copy()->addDays(20), 'organizer' => $bem, 'majors' => [], 'interests' => [], 'resources' => [0, 1, 8]],
            ['title' => 'Beasiswa Prestasi Akademik Undika', 'category' => 'scholarship', 'deadline_at' => $now->copy()->addDays(3), 'organizer' => $bem, 'majors' => ['Teknik Informatika', 'Sistem Informasi'], 'interests' => [], 'resources' => [0, 2]],
            ['title' => 'Beasiswa Riset Mahasiswa Berprestasi', 'category' => 'scholarship', 'deadline_at' => $now->copy()->endOfDay(), 'organizer' => $bem, 'majors' => [], 'interests' => ['research-writing'], 'resources' => []],
            ['title' => 'Lomba Hackathon Nasional 2026', 'category' => 'competition', 'deadline_at' => $now->copy()->addDays(3), 'organizer' => $hmti, 'majors' => ['Teknik Informatika', 'Sistem Informasi', 'Teknik Komputer'], 'interests' => ['web-development'], 'resources' => [3, 4, 9]],
            ['title' => 'Lomba Competitive Programming ICPC Mini', 'category' => 'competition', 'deadline_at' => $now->copy()->addDays(7), 'organizer' => $hmti, 'majors' => [], 'interests' => ['competitive-programming'], 'resources' => [3, 4]],
            ['title' => 'Business Plan Competition Mahasiswa', 'category' => 'competition', 'deadline_at' => $now->copy()->addDays(14), 'organizer' => $bem, 'majors' => ['Manajemen', 'Akuntansi'], 'interests' => ['entrepreneurship'], 'resources' => [5, 6]],
            ['title' => 'Lomba Desain Poster Kampanye Sosial', 'category' => 'competition', 'deadline_at' => $now->copy()->addDays(10), 'organizer' => $bem, 'majors' => ['Desain Komunikasi Visual'], 'interests' => ['graphic-design'], 'resources' => [9]],
            ['title' => 'Kompetisi Robotik Line Follower', 'category' => 'competition', 'deadline_at' => $now->copy()->addDays(25), 'organizer' => $hmti, 'majors' => ['Teknik Komputer'], 'interests' => ['robotics'], 'resources' => []],
            ['title' => 'Seminar Karier di Industri Teknologi', 'category' => 'event', 'deadline_at' => null, 'organizer' => $hmti, 'majors' => [], 'interests' => [], 'resources' => [10], 'event_start_at' => $now->copy()->addDays(15)],
            ['title' => 'Webinar Public Speaking untuk Mahasiswa', 'category' => 'event', 'deadline_at' => null, 'organizer' => $bem, 'majors' => [], 'interests' => ['public-speaking'], 'resources' => [], 'event_start_at' => $now->copy()->addDays(8)],
            ['title' => 'Workshop UI/UX Design Fundamentals', 'category' => 'event', 'deadline_at' => $now->copy()->addDays(5), 'organizer' => $hmti, 'majors' => ['Desain Komunikasi Visual', 'Teknik Informatika'], 'interests' => ['ui-ux-design'], 'resources' => [], 'event_start_at' => $now->copy()->addDays(6)],
            ['title' => 'Bazar dan Expo Karya Mahasiswa', 'category' => 'event', 'deadline_at' => null, 'organizer' => $bem, 'majors' => [], 'interests' => [], 'resources' => [], 'event_start_at' => $now->copy()->addDays(30)],
            ['title' => 'Beasiswa Yayasan Pendidikan Nusantara', 'category' => 'scholarship', 'deadline_at' => $now->copy()->addDays(18), 'organizer' => $bem, 'majors' => [], 'interests' => [], 'resources' => [7]],
            ['title' => 'Lomba Esai Kebangsaan Mahasiswa', 'category' => 'competition', 'deadline_at' => $now->copy()->addDays(12), 'organizer' => $bem, 'majors' => [], 'interests' => ['research-writing'], 'resources' => []],
            ['title' => 'Pelatihan Digital Marketing untuk UMKM', 'category' => 'event', 'deadline_at' => $now->copy()->addDays(4), 'organizer' => $bem, 'majors' => ['Manajemen'], 'interests' => ['digital-marketing'], 'resources' => [], 'event_start_at' => $now->copy()->addDays(5)],
            ['title' => 'Lomba Data Analytics Mahasiswa 2026', 'category' => 'competition', 'deadline_at' => $now->copy()->addDays(9), 'organizer' => $hmti, 'majors' => ['Sistem Informasi'], 'interests' => ['data-analysis'], 'resources' => []],

            // Expired (published, past deadline)
            ['title' => 'Beasiswa Semester Ganjil 2025 (Lampau)', 'category' => 'scholarship', 'deadline_at' => $now->copy()->subDays(10), 'organizer' => $bem, 'majors' => [], 'interests' => [], 'resources' => []],
            ['title' => 'Lomba UI Design Challenge 2025 (Lampau)', 'category' => 'competition', 'deadline_at' => $now->copy()->subDays(25), 'organizer' => $hmti, 'majors' => ['Desain Komunikasi Visual'], 'interests' => ['ui-ux-design'], 'resources' => []],

            // Rolling (no deadline), open to all majors
            ['title' => 'Program Magang Industri Mitra Kampus', 'category' => 'event', 'deadline_at' => null, 'organizer' => $bem, 'majors' => [], 'interests' => [], 'resources' => []],
            ['title' => 'Beasiswa Dana Darurat Mahasiswa', 'category' => 'scholarship', 'deadline_at' => null, 'organizer' => $bem, 'majors' => [], 'interests' => [], 'resources' => [8]],

            // Many resources
            ['title' => 'Beasiswa Unggulan Masyarakat Berprestasi', 'category' => 'scholarship', 'deadline_at' => $now->copy()->addDays(22), 'organizer' => $bem, 'majors' => [], 'interests' => [], 'resources' => [0, 1, 2, 7, 8]],

            // Additional variety to round out the ~30-opportunity demo set
            ['title' => 'Lomba Short Movie Mahasiswa Nasional', 'category' => 'competition', 'deadline_at' => $now->copy()->addDays(28), 'organizer' => $bem, 'majors' => ['Ilmu Komunikasi'], 'interests' => [], 'resources' => []],
            ['title' => 'Beasiswa Tahfiz dan Prestasi Keagamaan', 'category' => 'scholarship', 'deadline_at' => $now->copy()->addDays(17), 'organizer' => $bem, 'majors' => [], 'interests' => [], 'resources' => []],
            ['title' => 'Talkshow Alumni Sukses Berkarier di Startup', 'category' => 'event', 'deadline_at' => $now->copy()->addDays(6), 'organizer' => $hmti, 'majors' => [], 'interests' => ['entrepreneurship'], 'resources' => [], 'event_start_at' => $now->copy()->addDays(7)],
            ['title' => 'Lomba Cerdas Cermat Akuntansi dan Pajak', 'category' => 'competition', 'deadline_at' => $now->copy()->addDays(13), 'organizer' => $bem, 'majors' => ['Akuntansi'], 'interests' => [], 'resources' => []],
            ['title' => 'Beasiswa Mahasiswa Wirausaha Muda', 'category' => 'scholarship', 'deadline_at' => $now->copy()->addDays(21), 'organizer' => $bem, 'majors' => ['Manajemen'], 'interests' => ['entrepreneurship'], 'resources' => [5]],
            ['title' => 'Workshop Dasar Internet of Things (IoT)', 'category' => 'event', 'deadline_at' => $now->copy()->addDays(9), 'organizer' => $hmti, 'majors' => ['Teknik Komputer', 'Teknik Informatika'], 'interests' => ['robotics'], 'resources' => [], 'event_start_at' => $now->copy()->addDays(10)],
        ];

        foreach ($specs as $spec) {
            $this->opportunity($spec, $majors, $interests, $resources);
        }

        // Pending, rejected, archived — organizer's own queue for moderation demo.
        $this->opportunity([
            'title' => 'Lomba Fotografi Kampus (Menunggu Moderasi)', 'category' => 'competition',
            'deadline_at' => $now->copy()->addDays(16), 'organizer' => $hmti, 'majors' => [], 'interests' => [],
            'resources' => [], 'status' => 'pending',
        ], $majors, $interests, $resources);

        $this->opportunity([
            'title' => 'Beasiswa Prestasi Non-Akademik (Ditolak)', 'category' => 'scholarship',
            'deadline_at' => $now->copy()->addDays(11), 'organizer' => $bem, 'majors' => [], 'interests' => [],
            'resources' => [], 'status' => 'rejected', 'rejection_reason' => 'Dokumen persyaratan tidak lengkap, silakan lengkapi dan ajukan ulang.',
        ], $majors, $interests, $resources);

        $this->opportunity([
            'title' => 'Lomba Debat Bahasa Inggris 2025 (Diarsipkan)', 'category' => 'competition',
            'deadline_at' => $now->copy()->subDays(60), 'organizer' => $hmti, 'majors' => [], 'interests' => [],
            'resources' => [], 'status' => 'archived',
        ], $majors, $interests, $resources);
    }

    private function opportunity(array $spec, $majors, $interests, array $resources): void
    {
        $opportunity = Opportunity::firstOrCreate(
            ['title' => $spec['title']],
            [
                'description' => $spec['description'] ?? $this->placeholderDescription($spec['title'], $spec['category']),
                'category' => $spec['category'],
                'organizer_id' => $spec['organizer']->id,
                'source_url' => 'https://example.test/info/'.str()->slug($spec['title']),
                'deadline_at' => $spec['deadline_at'],
                'event_start_at' => $spec['event_start_at'] ?? null,
                'status' => $spec['status'] ?? 'published',
                'rejection_reason' => $spec['rejection_reason'] ?? null,
            ]
        );

        if ($opportunity->wasRecentlyCreated) {
            foreach ($spec['majors'] as $majorName) {
                $opportunity->majors()->create(['major' => $majorName]);
            }

            if ($spec['interests'] !== []) {
                $ids = collect($spec['interests'])->map(fn ($slug) => $interests[$slug] ?? null)->filter();
                $opportunity->interests()->sync($ids);
            }

            if ($spec['resources'] !== []) {
                $ids = collect($spec['resources'])->map(fn ($i) => $resources[$i]->id ?? null)->filter();
                $opportunity->resources()->sync($ids);
            }
        }
    }

    private function placeholderDescription(string $title, string $category): string
    {
        $byCategory = [
            'scholarship' => "Program {$title} ditujukan bagi mahasiswa aktif yang ingin mengembangkan potensi akademik maupun non-akademik. Pendaftar wajib melampirkan transkrip nilai terbaru, surat rekomendasi, dan esai motivasi singkat.",
            'competition' => "{$title} adalah kompetisi terbuka bagi mahasiswa untuk menunjukkan kemampuan dan kreativitas. Pendaftaran tim atau individu dilakukan melalui tautan sumber, lengkap dengan ketentuan teknis lomba.",
            'event' => "{$title} adalah acara kampus yang terbuka untuk seluruh mahasiswa. Informasi pendaftaran dan jadwal lengkap tersedia melalui tautan sumber.",
        ];

        return $byCategory[$category] ?? $title;
    }
}
