<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Dua project asli (KosKita dan Cleanesia) lengkap dengan thumbnail dan galeri.
 *
 * Aman dijalankan berulang: project dicari lewat slug, kategori dan teknologi
 * lewat firstOrCreate, galeri lewat path gambar. Berkas gambar disalin dari
 * database/seeders/images ke disk public.
 */
class RealProjectSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->projects() as $urutan => $data) {
            $this->seedProject($data, $urutan);
        }

        // Home dan filter kategori memakai cache, jadi dibersihkan agar data baru langsung tampil
        Cache::forget('portfolio.featured');
        Cache::forget('portfolio.categories');
    }

    /**
     * @param  array{
     *     name: string,
     *     category: string,
     *     project_date: string,
     *     short_description: string,
     *     description: string,
     *     repository_url: ?string,
     *     technologies: list<string>,
     *     folder: string,
     *     thumbnail: string,
     *     gallery: array<string, string>
     * }  $data
     */
    private function seedProject(array $data, int $urutan): void
    {
        $category = Category::firstOrCreate(
            ['slug' => Str::slug($data['category'])],
            ['name' => $data['category']],
        );

        $project = Project::firstOrNew(['slug' => Str::slug($data['name'])]);

        $project->fill([
            'name' => $data['name'],
            'short_description' => $data['short_description'],
            'description' => $data['description'],
            'category_id' => $category->id,
            'status' => 'published',
            'project_date' => $data['project_date'],
            'is_featured' => true,
            'project_url' => null,
            'repository_url' => $data['repository_url'],
        ]);

        if (! $project->exists) {
            // project pertama dibuat paling baru supaya tampil paling atas di Home
            $project->created_at = now()->subMinutes($urutan);
        }

        $project->thumbnail = $this->copyImage($data['folder'], $data['thumbnail'], 'projects/thumbnails');
        $project->save();

        $project->technologies()->sync(
            collect($data['technologies'])
                ->map(fn (string $name): int => Technology::firstOrCreate(
                    ['slug' => Str::slug($name)],
                    ['name' => $name],
                )->id)
                ->all(),
        );

        $sortOrder = 1;
        foreach ($data['gallery'] as $file => $caption) {
            $path = $this->copyImage($data['folder'], $file, 'projects/gallery');

            if ($path === null) {
                continue;
            }

            $project->images()->updateOrCreate(
                ['image' => $path],
                ['caption' => $caption, 'sort_order' => $sortOrder++],
            );
        }
    }

    /**
     * Salin satu gambar ke disk public dan kembalikan path relatifnya.
     */
    private function copyImage(string $folder, string $file, string $target): ?string
    {
        $source = database_path("seeders/images/{$folder}/{$file}");

        if (! File::exists($source)) {
            $this->command?->warn("Gambar tidak ditemukan: {$folder}/{$file}");

            return null;
        }

        $path = "{$target}/{$file}";
        Storage::disk('public')->put($path, File::get($source));

        return $path;
    }

    /**
     * Isi diambil dari catatan portofolio: masalah, proses, dan hasil tiap project.
     *
     * @return list<array<string, mixed>>
     */
    private function projects(): array
    {
        return [
            [
                'name' => 'KosKita',
                'category' => 'Web',
                'project_date' => '2026-06-30',
                'short_description' => 'Platform cari dan pesan kos di sekitar kampus Yogyakarta, lengkap dengan pencarian kos terdekat dan dashboard pengelola.',
                'description' => implode("\n\n", [
                    'KosKita dibuat untuk menjawab satu masalah: mencari dan memesan kos di sekitar kampus.',
                    'Aku mengerjakannya sendiri sebagai proyek full-stack tahun 2026, memakai PHP native, MySQL, Bootstrap, dan jQuery. Ada tiga peran pengguna: pencari kos, pemilik kos, dan admin.',
                    'Hasilnya, pengguna bisa mencari kos terdekat dengan rumus Haversine, melakukan reservasi, dan login. Ada juga dashboard untuk mengelola kos dan menyetujui booking.',
                ]),
                'repository_url' => 'https://github.com/rafa1606/koskita',
                'technologies' => ['PHP', 'MySQL', 'Bootstrap', 'jQuery'],
                'folder' => 'koskita',
                'thumbnail' => 'koskita-01-beranda.webp',
                'gallery' => [
                    'koskita-02-daftar-kos.webp' => 'Daftar kos',
                    'koskita-03-detail-kos.webp' => 'Detail kos',
                    'koskita-04-reservasi.webp' => 'Reservasi',
                    'koskita-05-dashboard-admin.webp' => 'Dashboard admin',
                    'koskita-06-kelola-kos.webp' => 'Kelola kos',
                ],
            ],
            [
                'name' => 'Cleanesia',
                'category' => 'Mobile',
                'project_date' => '2026-09-30',
                'short_description' => 'Rancangan aplikasi pemetaan sampah laut berbasis laporan warga dan deteksi AI untuk GEMASTIK XIX.',
                'description' => implode("\n\n", [
                    'Cleanesia memetakan sampah laut di pesisir Bali Selatan lewat kontribusi masyarakat.',
                    'Aku mengembangkannya bersama tim tiga orang untuk GEMASTIK XIX 2026, sebagai Frontend Developer. Tahapannya meliputi riset data, penyusunan design system, dan peta SVG. Teknologi yang dirancang adalah Flutter, TensorFlow Lite, dan Firebase.',
                    'Hasilnya berupa mockup 12 layar dan proposal.',
                ]),
                'repository_url' => null,
                'technologies' => ['Flutter', 'TensorFlow Lite', 'Firebase'],
                'folder' => 'cleanesia',
                'thumbnail' => 'cleanesia-cover.webp',
                'gallery' => [
                    'cleanesia-01-beranda.webp' => 'Beranda',
                    'cleanesia-02-foto-laporan.webp' => 'Foto laporan',
                    'cleanesia-03-detail-laporan.webp' => 'Detail laporan',
                    'cleanesia-04-laporan-terkirim.webp' => 'Laporan terkirim',
                    'cleanesia-05-aktivitas.webp' => 'Aktivitas',
                    'cleanesia-06-peta-sebaran.webp' => 'Peta sebaran',
                    'cleanesia-07-heatmap.webp' => 'Heatmap',
                    'cleanesia-08-profil.webp' => 'Profil',
                    'cleanesia-09-tentang.webp' => 'Tentang',
                ],
            ],
        ];
    }
}
