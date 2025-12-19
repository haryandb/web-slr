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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');                  // Judul berita
            $table->string('slug')->unique();         // Slug untuk URL
            $table->longText('content');              // Isi artikel (Indonesia + Arab)
            $table->text('excerpt')->nullable();      // Ringkasan (excerpt)
            $table->string('cover_image')->nullable(); // Gambar utama
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->foreignId('author_id')->constrained('users')->onDelete('cascade'); // Penulis
            $table->timestamp('published_at')->nullable(); // Waktu terbit
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
