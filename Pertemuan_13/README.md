# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

## 1. Identitas Mahasiswa
| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Naufalino Ahmad Saputra |
| **NPM** | 4525210139 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | 13 - Menelusuri dan Memodifikasi Aplikasi Laravel |
| **Tanggal** | Kamis, 24 Desember 2026 |

---

## 2. Panduan Instalasi

**Persyaratan:**
* PHP ^8.3 atau lebih baru
* Composer
* MySQL / SQLite (jika memakai MySQL, aktifkan terlebih dahulu di Laragon/XAMPP)
* Visual Studio Code
* Postman atau Thunder Client

**Langkah-langkah instalasi:**

```powershell
# 1. Install Laravel installer secara global (cukup sekali)
composer global require laravel/installer

# 2. Buat proyek Laravel baru (starterkit: none, testing framework: PHPUnit)
laravel new PerpustakaanUnivPancasilaApp

# 3. Masuk ke folder proyek
cd PerpustakaanUnivPancasilaApp

# 4. Aktifkan dukungan API
php artisan install:api
```

**Konfigurasi file `.env`:**
Sesuaikan `APP_NAME`, `APP_URL`, `DB_CONNECTION`, serta konfigurasi `DB_*` sesuai database yang digunakan (jika menggunakan SQLite, cukup pastikan `DB_CONNECTION=sqlite`).

```dotenv
DB_CONNECTION=sqlite
```

Setelah `.env` disesuaikan, jalankan migrasi dan seeder:

```powershell
php artisan migrate:fresh --seed
```

---

## 3. Panduan Running Laravel

Jalankan server lokal Laravel melalui terminal di VS Code:

```powershell
cd PerpustakaanUnivPancasilaApp
php artisan serve
```

Server akan aktif pada alamat:
```text
http://127.0.0.1:8000
```

Untuk mengecek seluruh daftar route API yang sudah terdaftar, buka terminal kedua dan jalankan:

```powershell
php artisan route:list --path=api
```

---

## 4. Screenshot Route (`routes/api.php`)

Berikut adalah tangkapan layar dari file `routes/api.php`:

![Screenshot routes/api.php](Dokumentasi/apiphp.png)

---

## 5. Percobaan Hasil API Per Route

Pengujian dilakukan menggunakan **Postman / Thunder Client** dengan base URL `http://127.0.0.1:8000/api` serta Header `Accept: application/json` dan `Content-Type: application/json`.

### 5.1. Route Buku

#### A. GET Semua Buku
* **Method:** `GET`
* **URL:** `http://127.0.0.1:8000/api/buku/get`
* **Hasil:**

<details>
<summary><b>Lihat Response JSON (200 OK) - GET /api/buku/get</b></summary>

```json
{
    "status": true,
    "data": [
        {
            "id": 1,
            "isbn": "978-602-03-2478-4",
            "nama_penulis": "Andrea Hirata",
            "title": "Laskar Pelangi",
            "jumlah_eksamplar": 10,
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 2,
            "isbn": "9782592743343",
            "nama_penulis": "Garett Von",
            "title": "Sit expedita eligendi ut.",
            "jumlah_eksamplar": 5,
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 3,
            "isbn": "9788270977970",
            "nama_penulis": "Carlie Schinner",
            "title": "Et omnis harum et et.",
            "jumlah_eksamplar": 7,
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 4,
            "isbn": "9788195414796",
            "nama_penulis": "Rusty Mertz",
            "title": "Quas odio qui et.",
            "jumlah_eksamplar": 17,
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 5,
            "isbn": "9795732838250",
            "nama_penulis": "Erin Corwin",
            "title": "Aut facere quisquam esse.",
            "jumlah_eksamplar": 15,
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 6,
            "isbn": "9795638098895",
            "nama_penulis": "Dr. Aaliyah Zboncak",
            "title": "Eos doloribus est ut consequuntur.",
            "jumlah_eksamplar": 10,
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 7,
            "isbn": "9781836016533",
            "nama_penulis": "Alicia Fadel",
            "title": "Iure reiciendis nihil eligendi.",
            "jumlah_eksamplar": 14,
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 8,
            "isbn": "9789921610666",
            "nama_penulis": "William Kihn",
            "title": "Quo eos sunt sint.",
            "jumlah_eksamplar": 2,
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 9,
            "isbn": "9792283127826",
            "nama_penulis": "Minnie Padberg",
            "title": "Odio dolorem sit enim maiores.",
            "jumlah_eksamplar": 6,
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 10,
            "isbn": "9787942052137",
            "nama_penulis": "Miss Aglae Pacocha I",
            "title": "Veritatis quasi veritatis et.",
            "jumlah_eksamplar": 7,
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 11,
            "isbn": "9799649779736",
            "nama_penulis": "Prof. Vivian Doyle",
            "title": "Nihil pariatur dolor blanditiis ea.",
            "jumlah_eksamplar": 9,
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 12,
            "isbn": "9791642883526",
            "nama_penulis": "Korbin Heller",
            "title": "Eius suscipit eveniet dignissimos.",
            "jumlah_eksamplar": 9,
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 13,
            "isbn": "9798232298500",
            "nama_penulis": "Jasen Ritchie",
            "title": "Voluptas illum aliquam voluptatibus.",
            "jumlah_eksamplar": 17,
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 14,
            "isbn": "9782781276164",
            "nama_penulis": "Natalia Hagenes",
            "title": "Voluptatem molestiae itaque.",
            "jumlah_eksamplar": 5,
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 15,
            "isbn": "9785111738202",
            "nama_penulis": "Gregorio Kihn",
            "title": "Similique consequatur.",
            "jumlah_eksamplar": 15,
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 16,
            "isbn": "9786771874002",
            "nama_penulis": "Prof. Rigoberto Predovic",
            "title": "Aut voluptatem accusantium.",
            "jumlah_eksamplar": 13,
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 17,
            "isbn": "9799938940144",
            "nama_penulis": "Candice Ortiz I",
            "title": "Et natus blanditiis.",
            "jumlah_eksamplar": 15,
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 18,
            "isbn": "9797681972955",
            "nama_penulis": "Israel Cartwright IV",
            "title": "Error voluptate nihil.",
            "jumlah_eksamplar": 10,
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 19,
            "isbn": "9780459514464",
            "nama_penulis": "Carroll Schimmel DDS",
            "title": "Omnis reprehenderit autem non.",
            "jumlah_eksamplar": 9,
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 20,
            "isbn": "9781836434122",
            "nama_penulis": "Julio Cassin",
            "title": "Voluptas esse vitae sed.",
            "jumlah_eksamplar": 13,
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 21,
            "isbn": "9794654395254",
            "nama_penulis": "Kenny Powlowski",
            "title": "Voluptatem deserunt molestiae dolor.",
            "jumlah_eksamplar": 7,
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        }
    ]
}
```

</details>

#### B. POST Tambah Buku
* **Method:** `POST`
* **URL:** `http://127.0.0.1:8000/api/buku/create`
* **Body (JSON):**
  ```json
  {
      "isbn": "978-602-000-001-1",
      "nama_penulis": "Tere Liye",
      "title": "Bumi",
      "jumlah_eksamplar": 5
  }
  ```
* **Hasil:**
<details>
<summary><b>Lihat Request Body JSON - POST /api/buku/create</b></summary>

```json
{
    "isbn": "978-602-000-001-1",
    "nama_penulis": "Tere Liye",
    "title": "Bumi",
    "jumlah_eksamplar": 5
}
```

</details>

#### C. PATCH Update Buku
* **Method:** `PATCH`
* **URL:** `http://127.0.0.1:8000/api/buku/update/1`
* **Body (JSON):**
  ```json
  {
      "isbn": "978-602-000-001-1",
      "nama_penulis": "Tere Liye",
      "title": "Bumi (Edisi Revisi)",
      "jumlah_eksamplar": 8
  }
  ```
* **Hasil:**
<details>
<summary><b>Lihat Response JSON (422 Unprocessable Content) - POST /api/buku/create</b></summary>

```json
{
    "message": "The isbn has already been taken.",
    "errors": {
        "isbn": [
            "The isbn has already been taken."
        ]
    }
}
```

</details>

#### D. DELETE Hapus Buku
* **Method:** `DELETE`
* **URL:** `http://127.0.0.1:8000/api/buku/delete/1`
* **Screenshot Hasil:**

<details>
<summary><b>Lihat Response JSON (200 OK) - DELETE /api/buku/delete/{id}</b></summary>

```json
{
    "status": true,
    "message": "Buku berhasil dihapus"
}
```

</details>

---

### 5.2. Route Anggota

#### A. GET Semua Anggota
* **Method:** `GET`
* **URL:** `http://127.0.0.1:8000/api/anggota/get`
* **Hasil:**

<details>
<summary><b>Lihat Response JSON (200 OK) - GET /api/anggota/get</b></summary>

```json
{
    "status": true,
    "data": [
        {
            "id": 1,
            "id_anggota": "AGT-0001",
            "nama_anggota": "Budi Santoso",
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 2,
            "id_anggota": "AGT-0968",
            "nama_anggota": "Otto Green",
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 3,
            "id_anggota": "AGT-3295",
            "nama_anggota": "Arnulfo Hill",
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 4,
            "id_anggota": "AGT-6025",
            "nama_anggota": "Maxime Treutel",
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 5,
            "id_anggota": "AGT-4181",
            "nama_anggota": "Melody Schumm",
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 6,
            "id_anggota": "AGT-7258",
            "nama_anggota": "Miss Rossie Daniel",
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 7,
            "id_anggota": "AGT-0440",
            "nama_anggota": "Noemie Christiansen",
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 8,
            "id_anggota": "AGT-8838",
            "nama_anggota": "Shaun Morar I",
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 9,
            "id_anggota": "AGT-5235",
            "nama_anggota": "Dr. Gerald Shanahan DDS",
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 10,
            "id_anggota": "AGT-1045",
            "nama_anggota": "Dr. Emmitt Kiehn",
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 11,
            "id_anggota": "AGT-8089",
            "nama_anggota": "Marcus Herzog",
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 12,
            "id_anggota": "AGT-9184",
            "nama_anggota": "Savanah Wiegand",
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 13,
            "id_anggota": "AGT-2559",
            "nama_anggota": "Edyth Rowe",
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 14,
            "id_anggota": "AGT-6095",
            "nama_anggota": "Frances Thompson IV",
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 15,
            "id_anggota": "AGT-9171",
            "nama_anggota": "Cheyanne Thompson",
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        {
            "id": 16,
            "id_anggota": "AGT-8382",
            "nama_anggota": "Miss Hanna Erdman",
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        }
    ]
}
```

</details>
  

#### B. POST Tambah Anggota
* **Method:** `POST`
* **URL:** `http://127.0.0.1:8000/api/anggota/create`
* **Body (JSON):**
  ```json
  {
      "id_anggota": "AGT-0999",
      "nama_anggota": "Naufalino Ahmad"
  }
  ```
* **Hasil:**

<details>
<summary><b>Lihat Response JSON (201 Created) - POST /api/anggota/create</b></summary>

```json
{
    "status": true,
    "message": "Anggota berhasil ditambahkan",
    "data": {
        "id_anggota": "AGT-0999",
        "nama_anggota": "Naufalino Ahmad",
        "updated_at": "2026-12-24T15:19:04.000000Z",
        "created_at": "2026-12-24T15:19:04.000000Z",
        "id": 17
    }
}
```

</details>

#### C. PATCH Update Anggota
* **Method:** `PATCH`
* **URL:** `http://127.0.0.1:8000/api/anggota/update/1`
* **Body (JSON):**
  ```json
  {
      "id_anggota": "AGT-0999",
      "nama_anggota": "Naufalino Ahmad Saputra"
  }
  ```
* **Hasil:**

<details>
<summary><b>Lihat Response JSON (422 Unprocessable Content) - POST /api/anggota/create</b></summary>

```json
{
    "message": "The id anggota has already been taken.",
    "errors": {
        "id_anggota": [
            "The id anggota has already been taken."
        ]
    }
}
```

</details>

#### D. DELETE Hapus Anggota
* **Method:** `DELETE`
* **URL:** `http://127.0.0.1:8000/api/anggota/delete/1`
* **Hasil:**

<details>
<summary><b>Lihat Response JSON (200 OK) - DELETE /api/anggota/delete/{id}</b></summary>

```json
{
    "status": true,
    "message": "Anggota berhasil dihapus"
}
```

</details>

---

### 5.3. Route Peminjaman Buku

#### A. GET Semua Peminjaman
- **Method:** `GET`
- **URL:** `http://127.0.0.1:8000/api/pinjam-buku/get`
- **Hasil:**

<details>
<summary><b>Lihat Response JSON (200 OK) - GET /api/pinjam-buku/get</b></summary>

```json
{
    "status": true,
    "data": []
}
```

</details>

---

#### B. POST Pinjam Buku
- **Method:** `POST`
- **URL:** `http://127.0.0.1:8000/api/pinjam-buku/create`
- **Body (JSON):**
  ```json
  {
      "id_anggota": 1,
      "id_buku": 1,
      "tanggal_pinjam": "2026-12-24"
  }
  ```
- **Hasil:**

<details>
<summary><b>Lihat Response JSON (422 Unprocessable Content) - POST /api/pinjam-buku/create</b></summary>

```json
{
    "message": "The selected id anggota is invalid. (and 1 more error)",
    "errors": {
        "id_anggota": [
            "The selected id anggota is invalid."
        ],
        "id_buku": [
            "The selected id buku is invalid."
        ]
    }
}
```

</details>

---

#### C. PATCH Kembalikan Buku
- **Method:** `PATCH`
- **URL:** `http://127.0.0.1:8000/api/pinjam-buku/update/1`
- **Body (JSON):**
  ```json
  {
      "tanggal_pengembalian": "2026-12-30"
  }
  ```
- **Hasil:**

<details>
<summary><b>Lihat Response JSON (200 OK) - PATCH /api/pinjam-buku/update/1</b></summary>

```json
{
    "status": true,
    "message": "Data peminjaman berhasil diperbarui",
    "data": {
        "id": 1,
        "id_anggota": 2,
        "id_buku": 2,
        "tanggal_pinjam": "2026-12-24T00:00:00.000000Z",
        "tanggal_pengembalian": null,
        "created_at": "2026-12-24T15:30:05.000000Z",
        "updated_at": "2026-12-24T15:30:05.000000Z",
        "anggota": {
            "id": 2,
            "id_anggota": "AGT-0968",
            "nama_anggota": "Otto Green",
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T14:42:04.000000Z"
        },
        "buku": {
            "id": 2,
            "isbn": "9782592743343",
            "nama_penulis": "Garett Von",
            "title": "Sit expedita eligendi ut.",
            "jumlah_eksamplar": 4,
            "created_at": "2026-12-24T14:42:04.000000Z",
            "updated_at": "2026-12-24T15:30:05.000000Z"
        }
    }
}
```

</details>

---

#### D. DELETE Hapus Peminjaman
- **Method:** `DELETE`
- **URL:** `http://127.0.0.1:8000/api/pinjam-buku/delete/1`
- **Hasil:**

<details>
<summary><b>Lihat Response JSON (200 OK) - DELETE /api/pinjam-buku/delete/1</b></summary>

```json
{
    "status": true,
    "message": "Data peminjaman berhasil dihapus"
}
```

</details>