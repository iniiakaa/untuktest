# 📋 Laporan Pengujian Otomatis — TestSprite AI

---

## 1️⃣ Metadata Dokumen

| Atribut | Detail |
|---|---|
| **Nama Proyek** | untuktest (Peta Priangan) |
| **URL Lokal** | http://untuktest.test |
| **Tanggal Pengujian** | 21 April 2026 |
| **Dibuat Oleh** | TestSprite AI (MCP) |
| **Framework** | Laravel 11 + Blade + Vanilla CSS |
| **Total Test Case** | 22 |
| **Tingkat Keberhasilan** | 50% (11 dari 22 dieksekusi, 10 Lulus, 1 Gagal) |

---

## 2️⃣ Ringkasan Eksekusi

| Status | Jumlah | Persentase |
|---|---|---|
| ✅ **Lulus (Passed)** | 10 | 45,5% |
| ❌ **Gagal (Failed)** | 1 | 4,5% |
| 🚫 **Terblokir (Blocked)** | 11 | 50,0% |
| **Total** | **22** | **100%** |

---

## 3️⃣ Detail Hasil Per Test Case

### 3.1 Kelompok: Autentikasi & Keamanan

| Kode | Nama Pengujian | Status | Link Hasil |
|---|---|---|---|
| TC002 | Wajib login saat membuka admin dashboard langsung | ✅ Lulus | [Lihat](https://www.testsprite.com/dashboard/mcp/tests/58272b06-815d-492e-a4c9-05c7f7fc5172/3f34432c-ad12-46d1-9b61-ce4e27dacfd8) |
| TC010 | Login dengan kredensial yang valid | ✅ Lulus | [Lihat](https://www.testsprite.com/dashboard/mcp/tests/58272b06-815d-492e-a4c9-05c7f7fc5172/f29b3547-cb75-4e6e-8b1b-5822ecb32196) |
| TC013 | Tampilkan error saat login dengan kredensial salah | ✅ Lulus | [Lihat](https://www.testsprite.com/dashboard/mcp/tests/58272b06-815d-492e-a4c9-05c7f7fc5172/2d1aac9f-ca82-4b8b-b948-ee2fd3b2fdaa) |
| TC006 | Wajib login saat membuka halaman profil langsung | 🚫 Terblokir | [Lihat](https://www.testsprite.com/dashboard/mcp/tests/58272b06-815d-492e-a4c9-05c7f7fc5172/e9d80a24-b56a-404d-92a7-4c3ff8aded46) |

**Catatan kelompok:**
- ✅ Middleware `auth` dan `is_admin` berfungsi dengan baik — akses langsung ke `/admin` berhasil diredirect ke halaman login.
- ✅ Validasi kredensial login bekerja dengan benar, baik skenario sukses maupun gagal.
- 🚫 TC006 terblokir karena server mengembalikan `400 Bad Request` — request HTTP dikirim ke port HTTPS. Ini adalah masalah konfigurasi tunnel/proxy TestSprite, bukan bug aplikasi.

---

### 3.2 Kelompok: Manajemen Profil Pengguna

| Kode | Nama Pengujian | Status | Link Hasil |
|---|---|---|---|
| TC012 | Perbarui nama dan email profil | ✅ Lulus | [Lihat](https://www.testsprite.com/dashboard/mcp/tests/58272b06-815d-492e-a4c9-05c7f7fc5172/7499585c-d50d-4fed-8b7d-c15d4a2ba1b8) |
| TC014 | Ganti password dengan password lama yang benar | ✅ Lulus | [Lihat](https://www.testsprite.com/dashboard/mcp/tests/58272b06-815d-492e-a4c9-05c7f7fc5172/41b1869a-c1e7-4a48-9c34-bc651d6c00ca) |
| TC015 | Tolak ganti password jika password lama salah | ✅ Lulus | [Lihat](https://www.testsprite.com/dashboard/mcp/tests/58272b06-815d-492e-a4c9-05c7f7fc5172/4afa317d-3bd8-4298-91bf-74e938ea3ca6) |

**Catatan kelompok:**
- ✅ Fitur `ProfileController` berjalan sempurna — update nama/email dan pergantian password (sukses maupun ditolak) semuanya lulus pengujian.

---

### 3.3 Kelompok: Halaman & Navigasi Publik

| Kode | Nama Pengujian | Status | Link Hasil |
|---|---|---|---|
| TC011 | Lihat konten utama homepage (discovery content) | ✅ Lulus | [Lihat](https://www.testsprite.com/dashboard/mcp/tests/58272b06-815d-492e-a4c9-05c7f7fc5172/9c047898-8733-490f-83e7-de592a8affd1) |
| TC016 | Navigasi dari Kuliner ke katalog Destinasi via navbar | ✅ Lulus | [Lihat](https://www.testsprite.com/dashboard/mcp/tests/58272b06-815d-492e-a4c9-05c7f7fc5172/20f228d1-b42d-4d9f-8722-3f76dafa10b0) |
| TC019 | Lihat konten halaman Event & Budaya regional | ✅ Lulus | [Lihat](https://www.testsprite.com/dashboard/mcp/tests/58272b06-815d-492e-a4c9-05c7f7fc5172/55f12d88-2fd9-4d8e-8b67-8b215bf8651a) |
| TC020 | Navigasi dari Kuliner ke Homepage via navbar | ✅ Lulus | [Lihat](https://www.testsprite.com/dashboard/mcp/tests/58272b06-815d-492e-a4c9-05c7f7fc5172/138ea5ff-7f84-4a8c-9f8d-6c8ab8b4e476) |
| TC022 | Navigasi antar halaman statis menggunakan navbar | ✅ Lulus | [Lihat](https://www.testsprite.com/dashboard/mcp/tests/58272b06-815d-492e-a4c9-05c7f7fc5172/953ab909-6787-4b1f-b234-b856b53cf394) |
| TC007 | Buka detail destinasi dari kartu featured di homepage | ❌ **Gagal** | [Lihat](https://www.testsprite.com/dashboard/mcp/tests/58272b06-815d-492e-a4c9-05c7f7fc5172/b80dbaf8-4741-4bf7-a8ca-733fb7d57c13) |
| TC017 | Lihat konten halaman Peta Priangan | 🚫 Terblokir | [Lihat](https://www.testsprite.com/dashboard/mcp/tests/58272b06-815d-492e-a4c9-05c7f7fc5172/da0f97b5-cef5-4082-9f95-232692e52e4b) |
| TC018 | Lihat konten halaman Kuliner | 🚫 Terblokir | [Lihat](https://www.testsprite.com/dashboard/mcp/tests/58272b06-815d-492e-a4c9-05c7f7fc5172/174005a8-1a25-419a-96d9-844d45982674) |
| TC021 | Navigasi dari Events ke halaman Map via navbar | 🚫 Terblokir | [Lihat](https://www.testsprite.com/dashboard/mcp/tests/58272b06-815d-492e-a4c9-05c7f7fc5172/e86bc3dc-19ea-4f96-85bc-25797d14c2b2) |

**Catatan kelompok:**
- ✅ Homepage dan navbar berfungsi baik. Navigasi antar halaman utama (Home, Event, Kuliner, Destinasi) berhasil diverifikasi.
- ❌ **TC007 GAGAL:** Klik pada kartu "Priangan Barat" di homepage tidak melakukan navigasi ke halaman detail. Kartu regional di homepage kemungkinan tidak memiliki link `<a href>` yang valid — hanya elemen visual tanpa navigasi.
- 🚫 TC017, TC018, TC021 terblokir karena error `400 Bad Request` (HTTP dikirim ke port HTTPS) saat tunnel TestSprite mencoba mengakses `/map`, `/culinary`, dan `/event`. Masalah ini terjadi secara intermiten — TC019 (halaman event) berhasil, menunjukkan ini adalah masalah koneksi tidak stabil, bukan bug aplikasi.

---

### 3.4 Kelompok: Destinasi — Data & Fitur untuk Pengunjung

| Kode | Nama Pengujian | Status | Link Hasil |
|---|---|---|---|
| TC001 | Temukan destinasi dari pencarian homepage hingga detail | 🚫 Terblokir | [Lihat](https://www.testsprite.com/dashboard/mcp/tests/58272b06-815d-492e-a4c9-05c7f7fc5172/b18dd445-352a-4349-a7a5-0e3d120303ac) |
| TC004 | Jelajahi destinasi berdasarkan kategori wilayah | 🚫 Terblokir | [Lihat](https://www.testsprite.com/dashboard/mcp/tests/58272b06-815d-492e-a4c9-05c7f7fc5172/cd481209-a183-415c-af3b-52cf4874382e) |
| TC005 | Navigasi dari detail destinasi ke katalog publik & paginasi | 🚫 Terblokir | [Lihat](https://www.testsprite.com/dashboard/mcp/tests/58272b06-815d-492e-a4c9-05c7f7fc5172/2cb49499-d782-4a2b-954f-fad796321912) |

**Catatan kelompok:**
- 🚫 Semua test terblokir karena **database tidak memiliki data destinasi** — halaman menampilkan "0 destinasi ditemukan" dan "Belum ada data destinasi."
- Untuk menjalankan test ini, database perlu di-seed terlebih dahulu dengan data destinasi menggunakan `php artisan db:seed`.

---

### 3.5 Kelompok: Manajemen Destinasi (Admin CRUD)

| Kode | Nama Pengujian | Status | Link Hasil |
|---|---|---|---|
| TC003 | Buat destinasi sebagai admin dan lihat di daftar admin | 🚫 Terblokir | [Lihat](https://www.testsprite.com/dashboard/mcp/tests/58272b06-815d-492e-a4c9-05c7f7fc5172/93703462-bdc4-43b9-a2b3-09fffa6f63e8) |
| TC008 | Edit destinasi yang ada sebagai admin | 🚫 Terblokir | [Lihat](https://www.testsprite.com/dashboard/mcp/tests/58272b06-815d-492e-a4c9-05c7f7fc5172/4c05d90f-7afb-42cf-b0ef-a506be8b18a5) |
| TC009 | Hapus destinasi sebagai admin | 🚫 Terblokir | [Lihat](https://www.testsprite.com/dashboard/mcp/tests/58272b06-815d-492e-a4c9-05c7f7fc5172/5b159afc-69a8-47a0-8d16-6e6254b987d9) |

**Catatan kelompok:**
- 🚫 Semua test CRUD admin terblokir karena **form "Tambah Destinasi" mewajibkan upload file gambar**, sementara agen TestSprite tidak memiliki file gambar yang dapat di-upload.
- Validasi form berfungsi benar (tooltip "Please select a file." muncul), namun menghambat pengujian otomatis.
- **Rekomendasi:** Jadikan field foto opsional saat membuat destinasi baru, atau sediakan gambar placeholder default, agar CRUD bisa diuji tanpa file upload.

---

## 4️⃣ Metrik Cakupan per Kelompok Fitur

| Kelompok Fitur | Total | ✅ Lulus | ❌ Gagal | 🚫 Terblokir | % Sukses |
|---|---|---|---|---|---|
| Autentikasi & Keamanan | 4 | 3 | 0 | 1 | 75% |
| Manajemen Profil Pengguna | 3 | 3 | 0 | 0 | 100% |
| Halaman & Navigasi Publik | 9 | 5 | 1 | 3 | 56% |
| Destinasi — Fitur Pengunjung | 3 | 0 | 0 | 3 | 0% |
| Manajemen Destinasi (Admin) | 3 | 0 | 0 | 3 | 0% |
| **TOTAL** | **22** | **10** | **1** | **11** | **45,5%** |

---

## 5️⃣ Temuan Kritis & Rekomendasi

### 🔴 Bug Ditemukan (Perlu Segera Diperbaiki)

| # | Masalah | Test Case | Dampak | Rekomendasi |
|---|---|---|---|---|
| 1 | **Kartu regional di homepage tidak bisa diklik** — klik pada kartu "Priangan Barat" tidak membuka halaman detail destinasi | TC007 | Pengunjung tidak bisa menavigasi ke detail dari homepage | Tambahkan `<a href="{{ route('destinations.index', ...) }}">` pada wrapper kartu regional di `resources/views/home.blade.php` |

---

### 🟡 Terblokir — Masalah Data & Konfigurasi

| # | Penyebab | Test Case Terdampak | Rekomendasi |
|---|---|---|---|
| 1 | **Database kosong** — tidak ada data destinasi | TC001, TC004, TC005 | Jalankan `php artisan db:seed` untuk mengisi data awal destinasi |
| 2 | **Upload gambar wajib** di form admin | TC003, TC008, TC009 | Jadikan field foto opsional atau tambahkan gambar default, sehingga pengujian otomatis bisa berjalan |
| 3 | **HTTP → HTTPS error** dari tunnel TestSprite (intermiten) | TC006, TC017, TC018, TC021 | Konfigurasi URL base TestSprite menggunakan `https://untuktest.test` alih-alih `http://`, atau pastikan Laravel Herd di-set untuk HTTP saja di port 80 |

---

### 🟢 Fitur yang Berfungsi Baik

| Fitur | Keterangan |
|---|---|
| ✅ Sistem Login & Logout | Autentikasi berjalan lancar, termasuk penanganan error kredensial salah |
| ✅ Proteksi Route Admin | Middleware `auth` + `is_admin` berhasil memblokir akses tanpa login |
| ✅ Manajemen Profil | Update nama/email dan ganti password (sukses & gagal) semuanya benar |
| ✅ Homepage & Carousel | Konten homepage tampil dengan baik |
| ✅ Navbar & Navigasi | Perpindahan antar halaman via navbar berjungsi dengan benar |
| ✅ Halaman Event & Budaya | Konten halaman event berhasil dimuat dan diverifikasi |

---

## 6️⃣ Langkah Selanjutnya

| Prioritas | Tindakan | Penanggung Jawab |
|---|---|---|
| 🔴 Tinggi | Perbaiki link kartu regional di homepage (TC007) | Developer |
| 🔴 Tinggi | Seed database dengan data destinasi awal | Developer |
| 🟡 Sedang | Buat field foto opsional di form tambah destinasi (atau tambah default) | Developer |
| 🟡 Sedang | Konfigurasi URL TestSprite ke `https://untuktest.test` untuk menghindari error HTTP/HTTPS | DevOps / Developer |
| 🟢 Rendah | Jalankan ulang TC003, TC008, TC009, TC006, TC017, TC018, TC021 setelah perbaikan di atas | QA / Developer |

---

