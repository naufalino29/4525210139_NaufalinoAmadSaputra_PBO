# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Naufalino Ahmad Saputra |
| **NPM** | 4525210139 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | 13 - Menelusuri dan Memodifikasi Aplikasi Laravel |
| **Tanggal** | Kamis, 24 Desember 2026 |

---

## 1. Deskripsi Proyek

Proyek **PerpustakaanUnivPancasilaApp** adalah aplikasi backend REST API berbasis framework **Laravel** untuk mengelola data perpustakaan, meliputi manajemen data **Buku**, **Anggota**, dan transaksi **Peminjaman Buku**.

---

## 2. Panduan Instalasi

**Persyaratan:**

- PHP 8.3 atau lebih baru
- Composer
- SQLite / MySQL (jika memakai MySQL, aktifkan terlebih dahulu pada Laragon atau XAMPP)
- Visual Studio Code
- Postman atau ekstensi Thunder Client

**Langkah instalasi:**

```powershell
cd PerpustakaanUnivPancasilaApp
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Force database\database.sqlite
php artisan migrate --seed
```

Pastikan konfigurasi database pada berkas `.env` menggunakan SQLite:

```dotenv
DB_CONNECTION=sqlite
```

> **Catatan:** Jangan pernah melakukan `git push` untuk file `.env`, folder `vendor`, dan folder `node_modules` ke GitHub.

---

## 3. Panduan Menjalankan Laravel

Jalankan server Laravel dari folder proyek:

```powershell
cd PerpustakaanUnivPancasilaApp
php artisan serve --host=127.0.0.1 --port=8000
```

Server dapat diakses pada alamat:

```text
http://127.0.0.1:8000
```

Untuk memeriksa seluruh route API yang terdaftar, gunakan terminal kedua:

```powershell
php artisan route:list --path=api
```

Hasil route yang terdaftar:

```text
GET|HEAD api/anggota/get
POST     api/anggota/create
PATCH    api/anggota/update/{id}
DELETE   api/anggota/delete/{id}

GET|HEAD api/buku/get
POST     api/buku/create
PATCH    api/buku/update/{id}
DELETE   api/buku/delete/{id}

GET|HEAD api/pinjam-buku/get
POST     api/pinjam-buku/create
PATCH    api/pinjam-buku/update/{id}
DELETE   api/pinjam-buku/delete/{id}
```

---

## 4. Tangkapan Layar Route API

Route API berada pada berkas `routes/api.php` yang menghubungkan endpoint HTTP ke masing-masing Controller (`BukuController`, `AnggotaController`, dan `PeminjamanBukuController`).

### Screenshot isi `routes/api.php`

```text
[Tempel tangkapan layar routes/api.php di sini]
```

**Kode sumber `routes/api.php`:**

```php
<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanBukuController;
use Illuminate\Support\Facades\Route;

Route::get('/buku/get', [BukuController::class, 'index']);
Route::post('/buku/create', [BukuController::class, 'store']);
Route::patch('/buku/update/{id}', [BukuController::class, 'update']);
Route::delete('/buku/delete/{id}', [BukuController::class, 'destroy']);

Route::get('/anggota/get', [AnggotaController::class, 'index']);
Route::post('/anggota/create', [AnggotaController::class, 'store']);
Route::patch('/anggota/update/{id}', [AnggotaController::class, 'update']);
Route::delete('/anggota/delete/{id}', [AnggotaController::class, 'destroy']);

Route::get('/pinjam-buku/get', [PeminjamanBukuController::class, 'index']);
Route::post('/pinjam-buku/create', [PeminjamanBukuController::class, 'store']);
Route::patch('/pinjam-buku/update/{id}', [PeminjamanBukuController::class, 'update']);
Route::delete('/pinjam-buku/delete/{id}', [PeminjamanBukuController::class, 'destroy']);
```

---

## 5. Percobaan API Per Route

Pengujian dilakukan pada server lokal `http://127.0.0.1:8000` menggunakan **Postman** atau **Thunder Client** dengan header:
- `Accept: application/json`
- `Content-Type: application/json` (untuk request `POST` dan `PATCH`)

### 5.1. Route GET — Mengambil Semua Buku

| Informasi | Keterangan |
| :--- | :--- |
| Method | `GET` |
| URL | `http://127.0.0.1:8000/api/buku/get` |
| Header | `Accept: application/json` |
| Body | Tidak ada |

**Hasil yang diharapkan:** `200 OK`

**Screenshot percobaan GET:**

```text
[Tempel tangkapan layar Postman/Thunder Client untuk GET /api/buku/get di sini]
```

---

### 5.2. Route POST — Menambahkan Buku

| Informasi | Keterangan |
| :--- | :--- |
| Method | `POST` |
| URL | `http://127.0.0.1:8000/api/buku/create` |
| Header | `Content-Type: application/json` |

**Body JSON yang dikirim:**

```json
{
  "isbn": "978-602-000-001-1",
  "nama_penulis": "Tere Liye",
  "title": "Bumi",
  "jumlah_eksamplar": 5
}
```

**Hasil yang diharapkan:** `201 Created`

```json
{
  "status": true,
  "message": "Buku berhasil ditambahkan",
  "data": { ... }
}
```

**Screenshot percobaan POST:**

```text
[Tempel tangkapan layar Postman/Thunder Client untuk POST /api/buku/create di sini]
```

---

### 5.3. Route POST — Menambahkan Peminjaman Buku

| Informasi | Keterangan |
| :--- | :--- |
| Method | `POST` |
| URL | `http://127.0.0.1:8000/api/pinjam-buku/create` |
| Header | `Content-Type: application/json` |

**Body JSON yang dikirim:**

```json
{
  "id_anggota": 1,
  "id_buku": 1,
  "tanggal_pinjam": "2026-12-24"
}
```

**Hasil yang diharapkan:** `201 Created` dan `jumlah_eksamplar` pada buku terkait otomatis berkurang `1`.

**Screenshot percobaan POST Peminjaman:**

```text
[Tempel tangkapan layar Postman/Thunder Client untuk POST /api/pinjam-buku/create di sini]
```

---

### 5.4. Route PATCH — Mengembalikan Buku

| Informasi | Keterangan |
| :--- | :--- |
| Method | `PATCH` |
| URL | `http://127.0.0.1:8000/api/pinjam-buku/update/1` |
| Header | `Content-Type: application/json` |

**Body JSON yang dikirim:**

```json
{
  "tanggal_pengembalian": "2026-12-30"
}
```

**Hasil yang diharapkan:** `200 OK` dan `jumlah_eksamplar` pada buku terkait otomatis bertambah kembali `1`.

**Screenshot percobaan PATCH Pengembalian:**

```text
[Tempel tangkapan layar Postman/Thunder Client untuk PATCH /api/pinjam-buku/update/1 di sini]
```

---

## 6. Pengujian Otomatis (PHPUnit)

Untuk menjalankan feature test pada logika peminjaman dan pengembalian buku:

```powershell
php artisan test --filter=PeminjamanBukuTest
```

**Screenshot hasil PHPUnit:**

```text
[Tempel tangkapan layar hasil php artisan test di sini]
```