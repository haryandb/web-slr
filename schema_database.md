## 🔹 Struktur Tabel Berita (Mirip WordPress)

### 1. `posts`

```php
Schema::create('posts', function (Blueprint $table) {
    $table->id();
    $table->string('title');                  // Judul berita
    $table->string('slug')->unique();         // Slug untuk URL
    $table->longText('content');              // Isi artikel (Indonesia + Arab)
    $table->text('excerpt')->nullable();      // Ringkasan (excerpt)
    $table->string('cover_image')->nullable();// Gambar utama
    $table->enum('status', ['draft','published','archived'])->default('draft'); 
    $table->foreignId('author_id')->constrained('users')->onDelete('cascade'); // Penulis
    $table->timestamp('published_at')->nullable(); // Waktu terbit
    $table->timestamps();
});
```

---

### 2. `categories`

(Mirip `wp_terms` untuk kategori berita)

```php
Schema::create('categories', function (Blueprint $table) {
    $table->id();
    $table->string('name');     // Nama kategori (misal: Hukum Islam, Kajian, Berita)
    $table->string('slug')->unique();
    $table->timestamps();
});
```

---

### 3. `post_category` (Pivot Many-to-Many)

(Mirip `wp_term_relationships`)

```php
Schema::create('post_category', function (Blueprint $table) {
    $table->foreignId('post_id')->constrained()->onDelete('cascade');
    $table->foreignId('category_id')->constrained()->onDelete('cascade');
    $table->primary(['post_id','category_id']);
});
```

---

### 4. `tags`

```php
Schema::create('tags', function (Blueprint $table) {
    $table->id();
    $table->string('name');   // Nama tag (misal: dzikir, tasbih, sholat)
    $table->string('slug')->unique();
    $table->timestamps();
});
```

---

### 5. `post_tag` (Pivot Many-to-Many)

```php
Schema::create('post_tag', function (Blueprint $table) {
    $table->foreignId('post_id')->constrained()->onDelete('cascade');
    $table->foreignId('tag_id')->constrained()->onDelete('cascade');
    $table->primary(['post_id','tag_id']);
});
```
