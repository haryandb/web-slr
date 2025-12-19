<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('post_views', function (Blueprint $table) {
            $table->id();

            // Kolom untuk menghubungkan dengan tabel posts
            $table->foreignId('post_id')
                ->constrained() // Membuat foreign key ke tabel 'posts'
                ->onDelete('cascade'); // Jika postingan dihapus, semua views terkait ikut terhapus

            // Kolom opsional untuk melacak pengunjung (misalnya, jika user login)
            // Jika Anda ingin melacak Guest Views juga, ini bisa nullable
            $table->foreignId('user_id')
                ->nullable()
                ->constrained() // Foreign key ke tabel 'users'
                ->onDelete('set null');

            // Kolom opsional untuk mencegah duplikasi views (misalnya, menggunakan IP atau Session ID)
            $table->string('viewer_ip', 45)->nullable();

            // Tanggal dan waktu view terjadi (Penting untuk perhitungan tren mingguan/bulanan)
            $table->timestamps();

            // Membuat index untuk pencarian cepat berdasarkan post_id dan created_at
            $table->index(['post_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_views');
    }
};
