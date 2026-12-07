# PayCom BLD: Platform Perakit PC Cerdas (Laravel 12 + MySQL + JWT + File Storage)

Aplikasi web **Laravel 12** (lanjutan dari arsitektur PHP MVC sebelumnya) dengan database **MySQL** untuk membantu pemula merakit PC secara terstruktur, memvalidasi kompatibilitas perangkat keras (*socket*, *RAM type*, *form factor*, *iGPU*), menghitung kebutuhan daya listrik (*TDP & Wattage*), menyimpan daftar rakitan PC secara permanen, serta dilengkapi **Autentikasi JWT**, **File Upload**, dan **File Storage**.

---

## Pemenuhan Ketentuan Proyek Kelompok (Tugas Awal & Tugas Lanjutan)

1. **Kelompok 3 Orang: Satu Repositori GitHub Bersama**
   - Anggota: `Dicky_208`, `Devano_211`, `Himam_179`
   - Alur kerja Git: pembuatan *branch* per fitur (`fitur/...`), pengajuan *Pull Request* ke `master`, dan *code review* oleh rekan tim sebelum *merge*.
2. **Migrasi ke Framework Laravel 12 (Arsitektur MVC + Eloquent ORM + MySQL):**
   - **Routing (`routes/web.php` & `routes/api.php`):** Memisahkan rute halaman web dan rute REST API `/api/*`.
   - **Models (`app/Models/*`):**
     - `app/Models/User.php` (tabel `users` dengan `role` dan `avatar_path`)
     - `app/Models/Component.php` (tabel `components` dengan `image_path`)
     - `app/Models/PcBuild.php` (tabel `pc_builds` dengan `user_id` dan `image_path`)
     - `app/Models/BuildItem.php` (tabel `build_items`)
   - **Controllers + Services + Middleware:**
     - `app/Http/Controllers/BuilderController.php` (halaman utama & Konfigurator PC)
     - `app/Http/Controllers/ComponentController.php` (CRUD komponen + upload gambar)
     - `app/Http/Controllers/BuildController.php` (CRUD rakitan + transaksi DB + upload foto)
     - `app/Http/Controllers/AuthWebController.php` (Login, Register, Profil, JWT Token panel, Storage Explorer)
     - `app/Http/Controllers/Api/AuthApiController.php`, `BuilderApiController.php`, `StorageApiController.php`
     - `app/Services/CompatibilityService.php`, `JwtService.php`, `StorageService.php`
     - `app/Http/Middleware/JwtAuthenticate.php` (alias `jwt.auth`)
   - **Views (`resources/views/*`):** Blade templates (`layouts/app.blade.php`, `builder/*`, `components/*`, `builds/*`, `auth/*`, `errors/404.blade.php`).
3. **4 Tabel Database Relasional (`database/migrations/*` & `database/paycom_builder.sql`):**
   - `users`: Akun pengguna untuk autentikasi JWT & avatar profil
   - `components`: Katalog komponen hardware (CPU, Motherboard, RAM, GPU, Storage, PSU, Casing) + kolom `image_path`
   - `pc_builds`: Data master rakitan PC tersimpan + relasi `user_id` & `image_path`
   - `build_items`: Relasi *foreign key* komponen per rakitan (`build_id -> pc_builds.id`, `component_id -> components.id`)
4. **CRUD Lengkap & API Sebelumnya Tetap Dipertahankan:**
   - **Katalog Komponen (`/components`):** Tambah komponen (+ upload foto), lihat/cari/filter katalog, ubah spesifikasi & harga, hapus komponen (dengan proteksi *foreign key* & pembersihan file).
   - **Rakitan PC (`/builds`):** Simpan rakitan (baik langsung dari Konfigurator maupun form Laravel), lihat daftar & detail rakitan, edit metadata & komponen, hapus rakitan.
   - **API Publik yang Dipertahankan:** `GET /api/components` dan `GET /api/price-estimate` tetap aktif dan kompatibel.

---

## Penerapan Topik Lanjutan (JWT, File Upload, & File Storage)

### 1. Autentikasi JWT (*JSON Web Token*)
- Menggunakan package **`firebase/php-jwt`** dengan algoritma **`HS256`** (`config/jwt.php`, TTL 24 jam).
- `App\Services\JwtService` menerbitkan token JWT berisi klaim `iss`, `iat`, `nbf`, `exp`, `sub`, `name`, `email`, dan `role`, serta memverifikasi token dari header `Authorization: Bearer <token>`.
- Middleware `App\Http\Middleware\JwtAuthenticate` (`jwt.auth`) melindungi endpoint API privat dan mengembalikan `401 Unauthorized` jika token tidak dikirim, rusak, atau kedaluwarsa.
- Halaman `/login`, `/register`, dan `/profile` menyediakan login web sekaligus panel token JWT aktif + penguji endpoint API langsung di browser.
- **Akun Demo (Password: `password123`):** `admin@paycom.id` (Admin) dan `user@paycom.id` (Member).

### 2. File Upload
- Formulir web (`enctype="multipart/form-data"`) dan endpoint API `POST /api/upload` memvalidasi file dengan aturan ketat Laravel Validator (`file|mimes:jpg,jpeg,png,webp|max:2048` untuk foto, dan `jpg,jpeg,png,webp,pdf` pada API upload).
- Terintegrasi di:
  - Upload **foto komponen** pada `/components/create` & `/components/edit`
  - Upload **foto hasil rakitan** pada `/builds/create`, `/builds/edit`, & form Konfigurator `/`
  - Upload **avatar pengguna** pada `/register` & `/profile`
  - Upload **via REST API JWT** (`POST /api/upload`, `POST /api/components`, `POST /api/builds`)

### 3. File Storage
- Menggunakan **Laravel Storage** disk `public` (`config/filesystems.php`) yang menyimpan file di `storage/app/public/` dan terhubung ke `public/storage` melalui `php artisan storage:link`.
- `App\Services\StorageService` mengelompokkan file ke subfolder `components/`, `builds/`, `avatars/`, dan `attachments/`, mencegah *path traversal*, serta otomatis menghapus file lama (`Storage::disk('public')->delete(...)`) saat gambar diganti atau data dihapus.
- Halaman `/profile` dan endpoint `GET /api/storage` menampilkan daftar seluruh file tersimpan lengkap dengan preview, MIME type, ukuran, dan URL publik.

---

## Daftar Rute Web & Endpoint API

### Rute Web (`routes/web.php`)
| Method | Rute | Controller & Method | Fungsi |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | `BuilderController@index` | Halaman utama & Konfigurator PC Builder |
| `GET` | `/login`, `/register`, `/profile` | `AuthWebController` | Halaman Login, Daftar, & Panel JWT + Storage |
| `POST` | `/login`, `/register`, `/logout`, `/profile` | `AuthWebController` | Proses autentikasi web & upload avatar |
| `GET` | `/components`, `/components/create`, `/components/edit` | `ComponentController` | Daftar, filter, & form CRUD komponen |
| `POST` | `/components/store`, `/components/update`, `/components/delete` | `ComponentController` | Simpan/ubah/hapus komponen (+ File Upload & Storage) |
| `GET` | `/builds`, `/builds/show`, `/builds/create`, `/builds/edit` | `BuildController` | Daftar, detail, & form CRUD rakitan PC |
| `POST` | `/builds/store`, `/builds/update`, `/builds/delete` | `BuildController` | Simpan/ubah/hapus rakitan (+ transaksi DB & upload) |

### Endpoint API (`routes/api.php`)
| Method | Endpoint | Auth | Fungsi |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/components` | Publik *(dipertahankan)* | Endpoint JSON katalog komponen dari MySQL |
| `GET` | `/api/price-estimate` | Publik *(dipertahankan)* | Endpoint status API estimasi harga |
| `POST` | `/api/auth/register` | Publik | Registrasi user (+ avatar) & terbitkan JWT |
| `POST` | `/api/auth/login` | Publik | Login email/password & terbitkan JWT Bearer token |
| `GET` | `/api/auth/me` | **JWT Bearer** | Profil pengguna & payload JWT aktif |
| `POST` | `/api/auth/refresh` | **JWT Bearer** | Terbitkan ulang token JWT baru |
| `POST` / `PUT` / `DELETE` | `/api/components`, `/api/components/{id}` | **JWT Bearer** | Tambah/ubah/hapus komponen via API (+ upload gambar) |
| `GET` / `POST` / `DELETE` | `/api/builds`, `/api/builds/{id}` | **JWT Bearer** | Kelola rakitan PC via API (+ kalkulasi server-side & upload) |
| `GET` / `POST` / `DELETE` | `/api/storage`, `/api/upload` | **JWT Bearer** | Lihat daftar file, upload `multipart/form-data`, & hapus file Storage |

---

## Dokumentasi Tangkapan Layar Antarmuka Aplikasi

Seluruh berkas gambar tangkapan layar disimpan di dalam direktori `docs/screenshots/`.

### 1. Halaman Beranda & Hero Section (`/`)
Tampilan Hero Section bertema *dark gaming* modern ala NZXT BLD dengan *headline* utama, navigasi ringkas, indikator daya *live*, tombol aksi cepat, serta 4 kartu garansi fitur inti.

![Halaman Beranda & Hero Section](docs/screenshots/01-landing-hero.png)

---

### 2. Showcase Template "The Player Series" (`/#player-series`)
Pilihan rakitan siap pakai (*Player: One*, *Player: Two*, *Player: Three*) lengkap dengan ilustrasi visual sasis PC, rincian spesifikasi kunci, harga estimasi pasar Indonesia, dan tombol 1-klik *"Muat ke Builder"*.

![Showcase Template The Player Series](docs/screenshots/02-player-series.png)

---

### 3. Konfigurator PC Interaktif & Sticky Summary 2-Kolom (`/#builder-section`)
Tata letak 2 kolom berdampingan (*side-by-side*). Kolom kiri memuat 7 slot komponen hardware (*CPU s.d. Casing*), sedangkan kolom kanan memuat *Ringkasan Rakitan*, status kompatibilitas, *Power Gauge* beban daya (Wattage), dan total estimasi biaya.

![Konfigurator PC Interaktif & Sticky Summary](docs/screenshots/03-bld-configurator.png)

---

### 4. Modal Pemilihan Komponen & Filter Kompatibilitas Otomatis
Jendela *pop-up* pencarian dan pemilihan komponen dengan mekanisme penyaringan pintar (otomatis menyaring Motherboard socket LGA1700 saat CPU LGA1700 dipilih, dan menyaring RAM DDR4 saat Motherboard DDR4 dipilih).

![Modal Pemilihan Komponen & Filter Kompatibilitas](docs/screenshots/04-modal-selector.png)

---

### 5. Hardware Warnings Engine & Validasi Kompatibilitas
Panel peringatan interaktif yang mendeteksi prosesor tanpa iGPU (grafis terintegrasi) jika belum ada kartu grafis terpasang, peringatan ketidakcocokan *form factor* casing, serta badge *"100% Kompatibel"*.

![Hardware Warnings Engine & Indikator Kompatibilitas](docs/screenshots/05-compatibility-warning.png)

---

### 6. Formulir Tambah & Edit Komponen Hardware (`/components/create` & `/components/edit`)
Antarmuka formulir input komponen dengan validasi ketat di sisi server untuk nama, harga, daya TDP, tipe socket, memori, dan *form factor*.

![Formulir Komponen Hardware](docs/screenshots/06-form-component.png)

---

### 7. Detail Spesifikasi & Perhitungan Daya Rakitan (`/builds/show`)
Rincian lengkap 7 komponen dalam satu rakitan tersimpan, grafik kebutuhan daya listrik, rekomendasi kapasitas PSU (*safety margin 1.5x*), dan kalkulasi total anggaran.

![Detail Spesifikasi Rakitan PC](docs/screenshots/07-detail-build.png)

---

### 8. Dokumen Lembar Cetak & Ekspor PDF Toko Fisik
Format cetak resmi (*print stylesheet*) dengan stempel *"100% KOMPATIBEL"*, rincian tabel spesifikasi rakitan, dan catatan teknis untuk dibawa ke toko komputer offline atau teknisi perakit.

![Lembar Cetak & Ekspor PDF](docs/screenshots/08-print-sheet.png)

---

### 9. Halaman Login Autentikasi JWT (`/login`)
Antarmuka login bertema *Titanium Graphite & Solar Amber* yang menerbitkan token JWT serta menyediakan pengisian cepat akun demo (`admin@paycom.id` / `user@paycom.id`).

![Halaman Login Autentikasi JWT](docs/screenshots/09-login-jwt.png)

---

### 10. Panel Profil, Token JWT Aktif, Pengujian API & File Storage Explorer (`/profile`)
Menampilkan profil pengguna + upload avatar, token JWT HS256 aktif beserta tombol salin dan uji langsung ke `GET /api/auth/me` (`HTTP 200`), serta daftar file pada `storage/app/public` dan form upload API `POST /api/upload`.

![Panel Profil, Token JWT & File Storage](docs/screenshots/10-profile-jwt-storage.png)

---

### 11. Fitur File Upload & Storage pada Formulir Komponen (`/components/create`)
Formulir CRUD komponen yang telah dilengkapi input *File Upload* foto komponen (`JPG/PNG/WEBP`, maks 2 MB) dan disimpan ke Laravel `Storage::disk('public')`.

![File Upload Foto Komponen](docs/screenshots/11-component-file-upload.png)

---

## Cara Menjalankan Aplikasi (XAMPP / Laragon / Artisan CLI)

### 1. Instalasi Dependensi & Konfigurasi Environment
```bash
composer install
```
Pastikan file `.env` mengarah ke database MySQL `paycom_builder` (port `3306`, user `root`) dan `FILESYSTEM_DISK=public`.

### 2. Siapkan Database MySQL, Storage Link, & Seeder
Jalankan MySQL pada XAMPP/Laragon, buat database `paycom_builder`, lalu jalankan:
```bash
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
```
*(Alternatif: impor berkas `database/paycom_builder.sql` melalui phpMyAdmin / `mysql -u root < database/paycom_builder.sql`.)*

### 3. Jalankan Web Server Laravel
```bash
php artisan serve --port=8000
```
Lalu buka `http://localhost:8000` di browser.

---

## Pengujian Otomatis

1. **Pengujian Laravel Feature & Unit Tests (Routes, JWT Auth, File Upload, File Storage, CRUD, & CompatibilityService):**
```bash
php artisan test
```
2. **Pengujian Engine JavaScript & Verifikasi UI Interaktif:**
```bash
node test/run-tests.js
node test/verify-r35.js
```
