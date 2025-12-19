<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProfilPostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 1. Cari atau buat pengguna (author)
        $author = User::firstOrCreate(
            ['email' => 'admin@umamedu.com'],
            [
                'name' => 'Admin UmamEdu',
                'password' => bcrypt('password'),
            ]
        );

        // 2. Cari atau buat kategori 'Profil'
        $profilCategory = Category::firstOrCreate(
            ['slug' => 'profil'],
            [
                'name' => 'Profil',
            ]
        );

        // 3. Data postingan profil
        $posts = [
            [
                'title' => 'Sejarah Singkat UmamEdu',
                'content' => '<p>Berawal dari sebuah gagasan untuk mencerahkan kehidupan bangsa, UmamEdu didirikan pada tahun 2024 dengan tujuan memberikan akses pendidikan berkualitas yang mudah dijangkau. Kami percaya bahwa pendidikan adalah kunci untuk membangun peradaban yang lebih baik.</p><p>Dengan semangat inovasi, kami terus mengembangkan platform ini agar dapat memenuhi kebutuhan belajar masyarakat modern.</p>',
            ],
            [
                'title' => 'Visi & Misi',
                'content' => '<h3>Visi</h3><p>Menjadi platform edukasi terdepan yang mencerahkan dan memberdayakan masyarakat melalui pengetahuan.</p><h3>Misi</h3><ul><li>Menyediakan konten pembelajaran yang relevan, berkualitas, dan mudah diakses.</li><li>Membangun komunitas belajar yang suportif dan kolaboratif.</li><li>Mengintegrasikan teknologi untuk menciptakan pengalaman belajar yang efektif dan menyenangkan.</li></ul>',
            ],
            [
                'title' => 'Struktur Organisasi',
                'content' => '<p>Struktur organisasi UmamEdu dirancang untuk menjadi ramping dan efisien, memastikan bahwa setiap keputusan dapat diambil dengan cepat untuk mendukung inovasi dalam pembelajaran. Dipimpin oleh seorang Direktur Eksekutif, kami memiliki beberapa departemen utama, termasuk Pengembangan Kurikulum, Teknologi & Platform, serta Kemitraan & Komunitas.</p>',
            ],
            [
                'title' => 'Kontak Kami',
                'content' => '<p>Kami senang mendengar dari Anda. Hubungi kami melalui:</p><ul><li><strong>Email:</strong> info@umamedu.com</li><li><strong>Telepon:</strong> (021) 123-4567</li><li><strong>Alamat:</strong> Jl. Pendidikan No. 1, Jakarta, Indonesia</li></ul>',
            ],
        ];

        // 4. Masukkan data ke database
        foreach ($posts as $postData) {
            $post = Post::create([
                'author_id' => $author->id,
                'title' => $postData['title'],
                'slug' => Str::slug($postData['title']),
                'excerpt' => Str::limit(strip_tags($postData['content']), 150),
                'content' => $postData['content'],
                'published_at' => now(),
                'status' => 'published'
            ]);

            // 5. Kaitkan postingan dengan kategori 'Profil'
            $post->categories()->attach($profilCategory->id);
        }
    }
}
