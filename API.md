# Dokumentasi API - PetCare

* **Base URL:** `http://127.0.0.1:8000/api`
* **Total Endpoint:** 21 Endpoint
* **Autentikasi:** Laravel Sanctum (Bearer Token)
* **Headers Wajib:**
  * `Accept: application/json`
  * `Authorization: Bearer {token}` *(Khusus endpoint yang memerlukan autentikasi)*

---

## A. Autentikasi (4 Endpoint)

| Method | Endpoint | Akses | Body / Parameter |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/register` | Public | `name`, `email`, `password`, `password_confirmation` |
| `POST` | `/api/login` | Public | `email`, `password` |
| `GET` | `/api/profile` | Admin & Adopter | - |
| `POST` | `/api/logout` | Admin & Adopter | - |

---

## B. Kategori Hewan (5 Endpoint)

| Method | Endpoint | Akses | Body / Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/categories` | Public | Menampilkan seluruh kategori |
| `GET` | `/api/categories/{id}` | Public | Menampilkan detail kategori |
| `POST` | `/api/categories` | Admin | `name` (wajib, unik), `description` |
| `PUT` | `/api/categories/{id}` | Admin | `name`, `description` |
| `DELETE` | `/api/categories/{id}` | Admin | Gagal (`409`) jika masih digunakan oleh data hewan |

---

## C. Data Hewan & Katalog (5 Endpoint)

| Method | Endpoint | Akses | Body / Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/pets` | Public | Mendukung `search`, `category_id`, `gender`, `status`, `min_age`, `max_age`, `sort_by`, `sort_order`, `page`, `per_page` |
| `GET` | `/api/pets/{id}` | Public | Menampilkan detail hewan beserta `image_url` |
| `POST` | `/api/pets` | Admin | `multipart/form-data`: `category_id`, `name`, `species`, `breed`, `age`, `gender`, `description`, `status`, `image` (maks 2 MB: JPG/JPEG/PNG/WEBP) |
| `PUT` | `/api/pets/{id}` | Admin | Untuk update beserta foto gunakan `POST` dengan field `_method=PUT` dan kirim seluruh field wajib |
| `DELETE` | `/api/pets/{id}` | Admin | Gagal (`409`) jika memiliki riwayat adopsi. Foto otomatis terhapus |

### Parameter Filter & Pagination (`GET /api/pets`)
* **Pencarian:** `search` (nama, spesies, ras) — contoh: `/api/pets?search=Milo`
* **Kategori:** `category_id` — contoh: `/api/pets?category_id=2`
* **Jenis Kelamin:** `gender` (`male` / `female`) — contoh: `/api/pets?gender=male`
* **Status:** `status` (`available` / `adopted`) — contoh: `/api/pets?status=available`
* **Rentang Usia (bulan):** `min_age`, `max_age` — contoh: `/api/pets?min_age=6&max_age=24`
* **Sorting:** `sort_by` (`name`, `age`, `created_at`) & `sort_order` (`asc`, `desc`)
* **Pagination:** `page`, `per_page` (maks 100) — contoh: `/api/pets?page=1&per_page=12`
* **Kombinasi Filter:** `/api/pets?category_id=2&gender=male&status=available&max_age=24`

---

## D. Pengajuan Adopsi Pengguna (3 Endpoint)

| Method | Endpoint | Akses | Body / Keterangan |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/adoptions` | Adopter | `pet_id`, `reason` |
| `GET` | `/api/my-adoptions` | Adopter | Melihat riwayat pengajuan pribadi |
| `GET` | `/api/my-adoptions/{id}` | Adopter | Melihat detail pengajuan pribadi |

---

## E. Pengelolaan Adopsi Admin (4 Endpoint)

| Method | Endpoint | Akses | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/adoptions` | Admin | Melihat seluruh pengajuan adopsi |
| `GET` | `/api/adoptions/{id}` | Admin | Melihat detail pemohon dan hewan |
| `PATCH` | `/api/adoptions/{id}/approve` | Admin | Menyetujui pengajuan (`approved`), mengubah status hewan ke `adopted`, dan otomatis menolak (`rejected`) pengajuan `pending` lainnya untuk hewan yang sama |
| `PATCH` | `/api/adoptions/{id}/reject` | Admin | Menolak pengajuan (`rejected`), hewan tetap `available` |

---

## F. Kode Status HTTP

| Status | Keterangan |
| :--- | :--- |
| `200 OK` | Permintaan berhasil diambil, diperbarui, atau dihapus |
| `201 Created` | Data baru atau pengajuan adopsi berhasil dibuat |
| `401 Unauthorized` | Belum login atau token Sanctum tidak valid |
| `403 Forbidden` | Role tidak memiliki hak akses |
| `404 Not Found` | Data tidak ditemukan |
| `409 Conflict` | Duplikasi pengajuan, hewan sudah diadopsi, atau kategori/hewan masih berelasi |
| `422 Unprocessable Content` | Validasi input atau format/ukuran foto gagal |
| `500 Internal Server Error` | Terjadi kesalahan pada server |

---

## G. Ringkasan Hasil Pengujian Backend

* **Versi Pengujian:** PetCare FullTest 13.1
* **Tanggal Pengujian:** 23 Desember 2026
* **Hasil:** `PASS: 200` | `FAIL: 0` | `SKIP: 0` | `TOTAL: 200` (**100% berhasil**)
* **Cakupan:** Autentikasi Sanctum, validasi login/register, pembatasan role, CRUD kategori & hewan, upload/ganti/hapus foto, pencarian/filter/sorting/pagination, pengajuan & riwayat adopsi, persetujuan/penolakan otomatis, pencegahan duplikasi, serta konsistensi status hewan dan pengajuan.
