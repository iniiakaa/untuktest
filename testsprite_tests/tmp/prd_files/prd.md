# Product Requirements Document (PRD)
# Aplikasi Web Pariwisata "Priangan" (Laravel Re-build)

## 1. Ringkasan Eksekutif (Executive Summary)
**Proyek:** Sistem Informasi Pariwisata Wilayah Priangan  
**Status:** Perancangan & Konversi (Dari native PHP ke Laravel)  

Web Pariwisata "Priangan" adalah sebuah platform digital berbasis web yang bertujuan mempromosikan pariwisata, budaya, acara (event), dan kuliner khas dari kawasan Priangan (Barat, Tengah, dan Timur) di wilayah Jawa Barat. 
Pada awalnya, proyek ini (Tubes) dibangun dengan menggunakan bahasa PHP Native. Fase proyek saat ini ditujukan untuk memodernisasi arsitektur web menuju format **Model-View-Controller (MVC)** menggunakan *framework* **Laravel** guna mencapai skalabilitas, keamanan, struktur kode yang lebih baik, serta kemudahan tim untuk kolaborasi pengembangan di masa mendatang.

## 2. Tujuan & Sasaran Proyek (Objectives)
1. **Modernisasi Arsitektur Kode:** Menghilangkan beban *spaghetti code* dari PHP Native dan mentransformasikan *routing*, interaksi *database*, serta manajemen *session/auth* ke dalam infrastruktur aman bawaan Laravel.
2. **Keamanan Data yang Optimal:** Mengganti algoritma `MD5` menjadi algoritma `Bcrypt` (Hashing bawaan Laravel), integrasi form dengan perlindungan dari CSRF (*Cross-Site Request Forgery*), dan perhitungan *prepared statements* via Eloquent ORM untuk mencegah SQL injection.
3. **Sentralisasi Aset Media:** Memanfaatkan mekanisme `Storage` Laravel untuk manajemen file (foto) yang lebih terstruktur dan aman.
4. **Peningkatan Skalabilitas Konten:** Memungkinkan penambahan fitur (Kuliner, Event, *Tracking*) kedepannya dengan hanya menambah *Model* dan *Migration* baru secara mulus.

## 3. Target Pengguna (User Personas)
* **Wisatawan / Publik (End-User):** Orang yang mengunjungi web untuk memperoleh wawasan visual (gambar) dan informasi destinasi wisata yang ada di dataran Priangan sebelum mereka menetapkan tujuan wisata dan kunjungan.
* **Administrator (Ops/Pemerintah):** Pengguna dengan hak akses sistem (Login). Bertugas *input* lokasi unik baru, edit gambar destinasi, atau menghapus data destinasi wisata.

## 4. Ruang Lingkup Sistem & Fitur (Scope)

### A. Tampilan Beranda & Pengunjung (Front-End / User Facing)
1. **Interactive Hero Section:** Memperlihatkan *Slide carousel* yang dapat digeser secara estetik (misal: Gunung Gede, Palabuhan Ratu).
2. **Kategorisasi Regional:** Kartu-kartu ringkas pembagian wilayah Priangan.
3. **Pencarian Terpusat (Global Search):** Bilah pencarian pada *Header* (*Navbar*) dengan implementasi *query Eloquent* (`LIKE %search%`) untuk memfilter kesesuaian parameter nama destinasi di seluruh basis data.
4. **Katalog Destinasi (`/destinations`):** Daftar *grid responsif* yang menampilkan semua entitas destinasi wisata dari *database*.
5. **Navigasi Statis Tambahan:** Rute independen untuk laman fitur *Peta Priangan*, *Event*, dan *Kuliner*.

### B. Otentikasi dan Otorisasi (Authentication)
1. **Modul Login & Registrasi:** Terenkripsi dan difasilitasi dengan `Laravel Auth`. 
2. **Middleware Otorisasi:** Pencegahan (*hard restriction*) jika pengguna non-otentikasi mencoba mengakses *dashboard admin* akan diarahkan ke laman login (`->middleware('auth')`).

### C. Admin Web Portal (Back-End CRUD)
**Manajemen Destinasi (`DestinationController`):**
- **Create:** GUI untuk proses *input* nama tempat, letak kawasan/wilayah, tautan *Google Maps*, dan *file upload* gambar yang teroptimisasi (via `Storage::put()`).
- **Read:** Tabel rekapitulasi data dari `destinations`. Dapat direpresentasikan menggunakan fitur paginasi bawaan Laravel.
- **Update:** Pengeditan nama/konten dan pergantian *file* gambar secara cerdas *(sistem menghapus file lama dari storage saat ada upload foto pengganti untuk efisiensi basis data server)*. 
- **Delete:** Hapus data dari pangkalan data berserta pelennyapan _image file_ terkait.

## 5. Arsitektur Teknis
### Tech Stack Utama
- **Framework Aplikasi:** Laravel (PHP)
- **Templating Engine:** Blade Templating (`.blade.php`)
- **Styling / CSS:** TailwinCSS (Di-*compile* via **Vite**) atau *Vanilla CSS legacy* yang diadopsi via Blade `@vite` resource.
- **Database:** MariaDB / MySQL (Interaksi via Eloquent). 

### Struktur Skema Database
Sistem relasional direpresentasikan oleh mekanisme *Migration*. 
```php
// 1. Table Users (`create_users_table`)
Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('email')->unique();
    $table->string('password'); // HASH Bcrypt
    $table->timestamps();
});

// 2. Table Destinations (`create_destinations_table`)
Schema::create('destinations', function (Blueprint $table) {
    $table->id();
    $table->string('name');            // Nama Tempat (Contoh: "Situ Cileunca")
    $table->string('wilayah');         // Opsi: "Priangan Selatan / Tengah"
    $table->string('image');           // Path file: "destinations/img-hash.png"
    $table->string('link')->nullable(); // External resource URI
    $table->timestamps();
});
```

## 6. Persyaratan Non-Fungsional 
- **User Interface (UI):** Tampilan Web wajib responsif di prangkat layar Desktop, Tablet, & Mobile. Pengalaman navigasi visual *navbar* dijaga agar konsisten.
- **Performa & Optimalisasi:** Mengimplementasikan Pagination Laravel (`->paginate()`) di halaman direktori rute publik agar aplikasi efisien di memori (*prevent overload loading*).
- **Keandalan:** Adanya Notifikasi (Alert / *Flash Session*) pada saat setelah pengguna / *admin* sukses mengkreasikan dan mengedit/menghapus data, login, dan *logout*.

## 7. Rencana Fase Implementasi Migrasi
1. **Fase Pengaturan Dasar:** Pembuatan proyek Laravel (`composer create-project`), konfigurasi enviroment `.env`, dan membangun skrip/file Migration.
2. **Fase Ekstraksi Tampilan:** Memisahkan *codebase* HTML statis (Tubes PHP native) menjadi komponen re-usable di Laravel (contoh: `layouts.app`, `partials.header`, `partials.footer`).
3. **Fase Fungsionalitas Publik:** Membentuk logika Eloquent untuk *merender* halaman beranda, halaman detail wisata individu, dan logika kolom pencarian.
4. **Fase Manajemen Otorisasi (Auth):** Pemasangan registrasi, sistem log masuk pengguna, dan *logout* (Bisa menggunakan pendukung ekosistem `Breeze` atau kustom).
5. **Fase CRUD & Storage Admin:** Penerapan *admin role* untuk mengarahkan pengguna ke *dashboard backend* untuk menyelesaikan proses input destinasi dan manajemen basis direktori `storage/app/public/`.
