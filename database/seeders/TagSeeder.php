<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // Daftar semua tag populer yang diidentifikasi dari website PWM DIY
        $tags = [
            'BentengMoralIslam',
            'MembantuKesehatanMuslim',
            'CabangRantingMasjidBerdampakUmat',
            'MTQIndonesia',
            'KepulanganJamaah',
            'Kesetiaan',
            'ElektronikPenyuluhAgama',
            'CitraPositif',
            'PimpinanWilayahMuhammadiyahDIY',
            'BidayatulHidayah',
            'Profesional',
            'KBHU',
            'WawasanKebangsaan',
            'Dirgahayu80',
            'MuchildKelasIX',
        ];

        foreach ($tags as $tagName) {
            // Mengganti CamelCase menjadi format yang lebih mudah dibaca untuk 'name'
            // Contoh: 'BentengMoralIslam' menjadi 'Benteng Moral Islam'
            $readableName = preg_replace('/(?<!^)([A-Z])/', ' $1', $tagName);

            Tag::firstOrCreate(
                [
                    'slug' => Str::slug($readableName), // Membuat slug dari nama yang sudah diubah
                ],
                [
                    'name' => $readableName,
                ]
            );
        }

        Tag::factory()->count(5)->create();
    }
}
