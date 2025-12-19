<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Main Menu Items
        $home = Menu::create(['name' => 'Home', 'link' => '/', 'order' => 1, 'icon' => 'fas fa-home']);
        $kabar = Menu::create(['name' => 'Kabar', 'link' => '/posts', 'order' => 2, 'icon' => 'fas fa-newspaper']);
        $refleksi = Menu::create(['name' => 'Refleksi', 'link' => '#', 'order' => 3, 'icon' => 'fas fa-lightbulb']);

        // Parent Menu: Profil
        $profil = Menu::create(['name' => 'Profil', 'link' => '#', 'order' => 4, 'icon' => 'fas fa-user']);
        $profil->children()->createMany([
            ['name' => 'Sejarah', 'link' => '/profil/sejarah', 'order' => 1, 'icon' => 'fas fa-history'],
            ['name' => 'Visi & Misi', 'link' => '/profil/visi-misi', 'order' => 2, 'icon' => 'fas fa-eye'],
            ['name' => 'Struktur Organisasi', 'link' => '/profil/struktur-organisasi', 'order' => 3, 'icon' => 'fas fa-sitemap'],
        ]);

        $program = Menu::create(['name' => 'Program', 'link' => '/program', 'order' => 5, 'icon' => 'fas fa-tasks']);

        // Parent Menu: Struktur Majelis-Lembaga
        $struktur = Menu::create(['name' => 'Struktur Majelis-Lembaga', 'link' => '#', 'order' => 6, 'icon' => 'fas fa-building']);
        $struktur->children()->createMany([
            ['name' => 'Majelis Tarjih', 'link' => '/struktur/majelis-tarjih', 'order' => 1, 'icon' => 'fas fa-balance-scale'],
            ['name' => 'Majelis Tabligh', 'link' => '/struktur/majelis-tabligh', 'order' => 2, 'icon' => 'fas fa-bullhorn'],
            ['name' => 'Majelis Pendidikan', 'link' => '/struktur/majelis-pendidikan', 'order' => 3, 'icon' => 'fas fa-graduation-cap'],
            ['name' => 'Lembaga lainnya', 'link' => '/struktur/lainnya', 'order' => 4, 'icon' => 'fas fa-university'],
        ]);

        $daerah = Menu::create(['name' => 'Muhammadiyah Daerah', 'link' => '/daerah', 'order' => 7, 'icon' => 'fas fa-map-marked-alt']);
        $amalUsaha = Menu::create(['name' => 'Amal Usaha', 'link' => '/amal-usaha', 'order' => 8, 'icon' => 'fas fa-hands-helping']);
        $dokumen = Menu::create(['name' => 'Dokumen', 'link' => '/dokumen', 'order' => 9, 'icon' => 'fas fa-file-alt']);
    }
}
