<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $categories = [
            // Kategori Konten Utama
            'Refleksi',
            'Kabar',
            'Breaking',

            // Kategori Berdasarkan Majelis dan Lembaga
            'Majelis Tarjih & Tajdid',
            'Majelis Tabligh',
            'Majelis Pendidikan Dasar Menengah & PNF', // PNF = Pendidikan Non Formal
            'Majelis Pembinaan Kader & Sumber Daya Insani',
            'Majelis Pembinaan Kesehatan Umum',
            'Majelis Pembinaan Kesejahteraan Sosial',
            'Majelis Ekonomi, Bisnis, & Pariwisata',
            'Majelis Pendayagunaan Wakaf',
            'Majelis Pemberdayaan Masyarakat',
            'Majelis Hukum & Hak Asasi Manusia',
            'Majelis Lingkungan Hidup',
            'Majelis Pustaka & Informasi',
            'Lembaga Pengembangan Pesantren',
            'Lembaga Pengembangan Cabang, Ranting, & Pembinaan Masjid',
            'Lembaga Pembinaan & Pengawasan Keuangan',
            'Lembaga Resiliensi Bencana (MDMC)',
        ];

        foreach ($categories as $categoryName) {
            Category::firstOrCreate(
                [
                    'slug' => Str::slug($categoryName), // Membuat slug dari nama kategori
                ],
                [
                    'name' => $categoryName,
                ]
            );
        }

        Category::factory()->count(5)->create();
    }
}
