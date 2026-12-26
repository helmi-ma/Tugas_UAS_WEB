# PetCare - Platform Adopsi dan Perawatan Hewan

Aplikasi web berbasis **Laravel 12** yang berfungsi sebagai penyedia RESTful API JSON sekaligus antarmuka pengguna (Blade + JavaScript Fetch API) untuk pengelolaan katalog, pencarian, serta alur pengajuan dan persetujuan adopsi hewan secara asinkron.

---

## Deskripsi Tema & Fitur Utama
**PetCare** adalah platform adopsi hewan yang menghubungkan calon pengadopsi (*adopter*) dengan pengelola (*admin*).
- **Publik / Guest:** Melihat katalog hewan, detail hewan, pencarian, filter (kategori, gender, status, rentang usia), *sorting*, dan *pagination*.
- **Adopter:** Registrasi & login (Sanctum), melihat profil, mengajukan adopsi, serta memantau riwayat dan status pengajuan pribadi.
- **Admin:** Manajemen penuh (CRUD) kategori hewan, data hewan (termasuk unggah & hapus foto otomatis), serta menyetujui atau menolak pengajuan adopsi.

---

## Arsitektur & Teknologi
- **Backend:** Laravel 12 (PHP) — RESTful API
- **Frontend:** Laravel Blade, Vite, JavaScript (Fetch API)
- **Autentikasi:** Laravel Sanctum (Bearer Token) & Role Middleware (`admin`, `adopter`)
- **Database:** MySQL (`petcare_db`) via Laragon
- **Dokumentasi API:** Lihat file [`API.md`](./API.md)
- **Repositori:** https://github.com/helmi-ma/Tugas_UAS_WEB.git

---

## Struktur Database & Relasi (ERD)

Project ini menggunakan 4 tabel utama yang saling berelasi menggunakan Eloquent ORM:

```mermaid
erDiagram
    USERS ||--o{ ADOPTION_APPLICATIONS : "mengajukan (1:N)"
    CATEGORIES ||--o{ PETS : "memiliki (1:N)"
    PETS ||--o{ ADOPTION_APPLICATIONS : "diajukan untuk (1:N)"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        enum role "admin | adopter"
        timestamps created_at_updated_at
    }

    CATEGORIES {
        bigint id PK
        string name UK
        text description
        timestamps created_at_updated_at
    }

    PETS {
        bigint id PK
        bigint category_id FK
        string name
        string species
        string breed
        integer age "dalam bulan"
        enum gender "male | female"
        text description
        string image_path
        enum status "available | adopted"
        timestamps created_at_updated_at
    }

    ADOPTION_APPLICATIONS {
        bigint id PK
        bigint user_id FK
        bigint pet_id FK
        text reason
        enum status "pending | approved | rejected"
        timestamps created_at_updated_at
    }
```

**Ringkasan Relasi:**
- **User → AdoptionApplication (One-to-Many):** Satu pengguna dapat membuat banyak pengajuan adopsi.
- **Category → Pet (One-to-Many):** Satu kategori memiliki banyak data hewan.
- **Pet → AdoptionApplication (One-to-Many):** Satu hewan bisa menerima banyak pengajuan, namun hanya **satu** yang dapat berstatus `approved` (pengajuan `pending` lainnya otomatis berubah menjadi `rejected`).

---

## Langkah Instalasi & Menjalankan Proyek

Pastikan **PHP**, **Composer**, **Node.js**, **NPM**, dan **Laragon (MySQL)** sudah terinstal dan aktif.

1. **Clone Repositori**
   ```bash
   git clone https://github.com/helmi-ma/Tugas_UAS_WEB.git
   cd Tugas_UAS_WEB
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi Environment**
   Salin file `.env.example` menjadi `.env`:
   ```bash
   copy .env.example .env
   ```
   Generate application key:
   ```bash
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database di dalam `.env`:
   ```env
   APP_NAME=PetCare
   APP_URL=[http://127.0.0.1:8000](http://127.0.0.1:8000)
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=petcare_db
   DB_USERNAME=root
   DB_PASSWORD=
   FILESYSTEM_DISK=public
   ```

4. **Migrasi & Seeding Database**
   ```bash
   php artisan config:clear
   php artisan migrate
   php artisan db:seed --class=AdminUserSeeder
   php artisan db:seed --class=PetSeeder
   ```
   *(Jangan jalankan `migrate:fresh` jika menggunakan database yang sudah berisi data).*

5. **Hubungkan Storage Foto**
   ```bash
   php artisan storage:link
   ```

6. **Jalankan Server** (buka 2 terminal berbeda di folder `Tugas_UAS_WEB`)
   - **Terminal 1:** `php artisan serve`
   - **Terminal 2:** `npm run dev`

7. **Akses Aplikasi**
   - Web App: `http://127.0.0.1:8000`
   - API Base URL: `http://127.0.0.1:8000/api`

---

## Kredensial Akun Uji (Demo)

| Role | Nama | Email | Password |
| :--- | :--- | :--- | :--- |
| **Admin** | Admin PetCare | `admin@petcare.test` | `password123` |
| **Adopter** | *(Daftar melalui halaman Register)* | - | - |

---

## Pembagian Tugas Tim

| Anggota | Tanggung Jawab |
| :--- | :--- |
| **Helmi** | Setup Laravel, konfigurasi database, autentikasi Sanctum, middleware & role |
| **Brilli** | CRUD kategori, data & foto hewan, filter/pagination katalog, sistem pengajuan adopsi & pengujian backend |
| **Rudi** | Desain antarmuka frontend, dashboard admin & adopter, integrasi API (Fetch) |
| **Diyah** | Dokumentasi (`README.md`, `API.md`, ERD) |
| **Vina** | Laporan, PPT, panduan penggunaan, dan persiapan demo |
