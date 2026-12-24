# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Naufalino Ahmad Saputra |
| **NPM** | 4525210139 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | 10 - Exception Handling dan Pemrograman Defensif |
| **Tanggal** | Kamis, 5 November 2026 |

---

## 1. Implementasi Java

### 1.1. File: `PerpustakaanException.java`
**Penjelasan Kode:**
> Kelas abstrak induk bagi seluruh *custom exception* pada domain perpustakaan (`package id.ac.univpancasila.perpustakaan.exception`). Kelas ini mewarisi `RuntimeException` (*unchecked exception*) sehingga seluruh kegagalan domain dapat ditangkap dalam satu blok `catch (PerpustakaanException e)` tanpa menelan kesalahan pemrograman lain dan tanpa memaksa deklarasi `throws` pada setiap pemanggil. Menyediakan dua konstruktor `protected`: `(String pesan)` dan `(String pesan, Throwable penyebab)`.

**Bukti Eksekusi (Screenshot):**
![SS PerpustakaanException.java](Dokumentasi/PerpustakaanExceptionjava.png)

### 1.2. File: `AnggotaTidakDitemukanException.java`
**Penjelasan Kode:**
> Subclass dari `PerpustakaanException` yang dilempar saat ID anggota yang diminta belum terdaftar di sistem. Menyimpan atribut `private final String idAnggota` beserta *getter* `getIdAnggota()` dan memanggil `super("Anggota dengan ID " + idAnggota + " tidak ditemukan")` agar pemanggil dapat mengambil data penyebab error secara langsung.

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal)*:
![SS Before AnggotaTidakDitemukanException.java](Dokumentasi/anggotatidakditemukanbeforejava.png)

### 1.3. File: `BatasPinjamTerlampauiException.java`
**Penjelasan Kode:**
> Subclass dari `PerpustakaanException` yang dilempar ketika anggota telah mencapai batas maksimum peminjaman (`BATAS_PINJAM = 3`). Exception ini membawa dua data: `idAnggota` (`getIdAnggota()`) dan `batas` (`getBatas()`). *Catatan:* pada kode awal, nilai `batas` belum disertakan ke dalam teks pesan konstruktor `super(...)` dan dapat ditambahkan agar pesan semakin informatif.

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal)*:
![SS Before BatasPinjamTerlampauiException.java](Dokumentasi/BatasPinjamanTerlampauiExceptionbeforejava.png)

### 1.4. File: `BukuSedangDipinjamException.java`
**Penjelasan Kode:**
> Subclass dari `PerpustakaanException` yang dilempar ketika stok eksemplar buku bernilai `<= 0` (sedang dipinjam seluruhnya). Membawa dua atribut: `isbn` (untuk pemrosesan sistem) dan `judul` (untuk pesan yang lebih bermakna bagi pengguna), masing-masing diakses melalui `getIsbn()` dan `getJudul()`. *Catatan:* terdapat spasi ganda setelah kata `ISBN` pada string pesan.

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal)*:
![SS Before BukuSedangDipinjamException.java](Dokumentasi/BukuSedangDipinjamExceptionjavabefore.png)

### 1.5. File: `BukuTidakDitemukanException.java`
**Penjelasan Kode:**
> Subclass dari `PerpustakaanException` yang dilempar ketika ISBN tidak ditemukan pada katalog. Menerapkan pola *exception* pembawa data dengan atribut `private final String isbn`, pesan `"Buku dengan ISBN " + isbn + " tidak ditemukan"`, dan *getter* `getIsbn()` untuk memudahkan pemrosesan lanjutan (seperti pembentukan respons error HTTP 404 pada sesi berikutnya).

**Bukti Eksekusi (Screenshot):**
- **Before** *(Kondisi awal)*:
![SS Before BukuTidakDitemukanException.java](Dokumentasi/BukuTidakDitemukanExceptionjavabefore.png)

### 1.6. File: `LibraryServiceKotor.java` & `LibraryService.java`
**Penjelasan Kode:**
> `LibraryServiceKotor.java` merupakan versi awal method `pinjam()` dengan percabangan `if-else` bersarang 4 tingkat yang hanya mengembalikan `false` ketika gagal sehingga pemanggil tidak mengetahui alasan kegagalan. Pada `LibraryService.java`, method tersebut direfaktor menjadi pola **guard clause** yang datar dan mudah dibaca, melempar *custom exception* spesifik untuk setiap pelanggaran aturan, serta menambahkan method `getSemuaJudul()` untuk kebutuhan ekspor laporan.

**Bukti Eksekusi (Screenshot):**
- **Before** *(`LibraryServiceKotor.java` — kondisi awal bersarang 4 tingkat)*:
![SS Before LibraryServiceKotor.java](Dokumentasi/libraryservicekotorjava.png)

- **After** *(`LibraryService.java` — hasil refactoring guard clause)*:
![SS After LibraryService.java](Dokumentasi/libraryservicejava.png)

### 1.7. File: `PerpustakaanService.java`
**Penjelasan Kode:**
> Kelas layanan interaksi konsol menggunakan `Scanner` yang menyediakan `tambahAnggota()`, `tambahBuku()`, dan `pinjamBuku()`. Method `tambahBuku()` memvalidasi input angka menggunakan `try-catch (NumberFormatException)` dan menolak stok `<= 0`. Method `pinjamBuku()` menangkap `PerpustakaanException` lalu menggunakan *pattern matching* `instanceof` untuk menampilkan detail atribut dari keempat jenis *exception* domain, disertai `catch (Exception e)` untuk kesalahan tak terduga. *Catatan:* pada validasi `idAngota.isEmpty()` perlu ditambahkan `continue;` agar alur kembali ke awal loop tanpa meminta ISBN.

**Bukti Eksekusi (Screenshot):**
![SS PerpustakaanService.java](Dokumentasi/perpustakaanservicejava.png)

### 1.8. File: `Main.java`
**Penjelasan Kode:**
> Titik masuk (*entry point*) aplikasi interaktif dengan menu `1. Tambah Buku`, `2. Tambah Anggota`, `3. Pinjam Buku`, dan `0. Keluar`. Saat pengguna memilih keluar, program memanggil `eksporLaporan(libService)` untuk menulis daftar buku, sisa stok, dan status ketersediaan (`Tersedia` / `Tidak Tersedia`) ke `laporan_buku.txt` menggunakan *try-with-resources* (`PrintWriter` dan `FileWriter`) dengan penanganan `IOException`.

**Bukti Eksekusi (Screenshot):**
![SS Main.java](Dokumentasi/Mainjava.png)

### 1.9. File Pendukung Proyek (`pom.xml`, `Anggota.java`, `Buku.java`, `Jurusan.java`)
**Penjelasan Kode:**
> Berkas konfigurasi Maven (`pom.xml`, Java 25, `net.datafaker:datafaker:2.1.0`, dan `exec-maven-plugin:3.5.0` menuju `id.ac.univpancasila.perpustakaan.Main`) serta kelas model dari sesi sebelumnya: `Buku.java` (komposisi dengan *nested class* `Buku.Bab` dan `List.copyOf()`), `Jurusan.java` (agregasi dengan `Jurusan.Mahasiswa` dan `List.copyOf()`), dan `Anggota.java` (pewarisan dari `Jurusan` dengan pengecekan masa keanggotaan 3 tahun).

**Bukti Eksekusi (Screenshot):**
- **Konfigurasi Maven (`pom.xml`)**:
![SS pom.xml](Dokumentasi/pomxml.png)
- **Model (`Anggota.java`)**:
![SS Anggota.java](Dokumentasi/anggotajava.png)
- **Model (`Buku.java`)**:
![SS Buku.java](Dokumentasi/bukujava.png)
- **Model (`Jurusan.java`)**:
![SS Jurusan.java](Dokumentasi/jurusanjava.png)

### Output
**Output Program:**
![Output Java](Dokumentasi/Output%20java.png)

---

## 2. Implementasi PHP

### 2.1. File: `PerpustakaanException.php`
**Penjelasan Kode:**
> Kelas abstrak induk seluruh *exception* domain pada namespace `Perpustakaan\Exception`, diturunkan dari `RuntimeException`. Karena PHP tidak mengenal *checked exception* (seluruh *exception* setara *unchecked* di Java), dokumentasi anotasi `@throws` pada PHPDoc menjadi sangat penting bagi pembaca kode.

**Bukti Eksekusi (Screenshot):**
![SS PerpustakaanException.php](Dokumentasi/PerpustakaanExceptionphp.png)

### 2.2. File: `AnggotaTidakDitemukanException.php`
**Penjelasan Kode:**
> Kelas `final` turunan `PerpustakaanException` yang memanfaatkan *constructor property promotion* (`private readonly string $idAnggota`) dan menyediakan getter `getIdAnggota()`.

**Bukti Eksekusi (Screenshot):**
![SS AnggotaTidakDitemukanException.php](Dokumentasi/anggotatidakditemukanphp.png)

### 2.3. File: `BatasPinjamTerlampauiException.php` *(semula `BatasPinjamanTerlampauException.php`)*
**Penjelasan Kode:**
> Kelas `final` turunan `PerpustakaanException` yang membawa `private readonly string $idAnggota` dan `private readonly int $batas`, dengan pesan `"Anggota {$idAnggota} telah mencapai batas peminjaman ({$batas} buku)."` serta getter `getIdAnggota()` dan `getBatas()`. *Catatan perbaikan:* nama berkas asli `BatasPinjamanTerlampauException.php` tidak cocok dengan nama kelas `BatasPinjamTerlampauiException` sehingga wajib disamakan menjadi `BatasPinjamTerlampauiException.php` agar sesuai aturan autoloading PSR-4 Composer.

**Bukti Eksekusi (Screenshot):**
![SS BatasPinjamTerlampauiException.php](Dokumentasi/BatasPinjamanTerlampauiExceptionbeforephp.png)

### 2.4. File: `BukuSedangDipinjamException.php`
**Penjelasan Kode:**
> Kelas `final` turunan `PerpustakaanException` yang membawa `$isbn` dan `$judul` sebagai properti `private readonly`, lengkap dengan getter `getIsbn()` dan `getJudul()`.

**Bukti Eksekusi (Screenshot):**
![SS BukuSedangDipinjamException.php](Dokumentasi/bukutsedangdipinjamExceptionphp.png)

### 2.5. File: `BukuTidakDitemukanException.php`
**Penjelasan Kode:**
> Kelas `final` turunan `PerpustakaanException` yang menyimpan `private readonly string $isbn` melalui *constructor property promotion* dan menyediakan getter `getIsbn()`.

**Bukti Eksekusi (Screenshot):**
![SS BukuTidakDitemukanException.php](Dokumentasi/bukut%20tidak%20di%20temukanExceptionphp.png)

### 2.6. File: `LibraryServiceKotor.php` & `LibraryService.php`
**Penjelasan Kode:**
> `LibraryServiceKotor.php` adalah versi awal method `pinjam()` bersarang 4 tingkat yang mengembalikan `bool` tanpa detail alasan kegagalan (dan belum memiliki deklarasi `namespace Perpustakaan\Service;`). Setelah direfaktor di `LibraryService.php`, method `pinjam()` bertipe kembalian `void`, menerapkan *guard clause* yang melempar *custom exception* spesifik, dilengkapi anotasi PHPDoc `@throws`, serta memiliki `getSemuaJudul(): array`. Keduanya memakai konstanta bertipe `public const int BATAS_PINJAM = 3;` (membutuhkan PHP 8.3+ sesuai `composer.json`).

**Bukti Eksekusi (Screenshot):**
- **`LibraryServiceKotor.php`** *(kode awal bersarang 4 tingkat)*:
![SS LibraryServiceKotor.php](Dokumentasi/libraryservicekotorphp.png)

- **`LibraryService.php`** *(hasil refactoring guard clause)*:
![SS LibraryService.php](Dokumentasi/libraryservicephp.png)

### 2.7. File: `PerpustakaanService.php`
**Penjelasan Kode:**
> Kelas layanan pada namespace `Perpustakaan\Service` yang mengelola koleksi objek `Buku` melalui method `tambahKoleksi(Buku $buku)`, `cariKoleksi(string $nomorInduk): ?Buku`, `pinjam()`, dan `kembalikan()`.

**Bukti Eksekusi (Screenshot):**
![SS PerpustakaanService.php](Dokumentasi/perpustakaanservicephp.png)

### 2.8. File: `Main.php`
**Penjelasan Kode:**
> Skrip utama di luar folder `src/` yang memuat autoloader Composer (`vendor/autoload.php`), menambahkan buku `'111'` (`Laskar Pelangi`, stok 1) dan `'222'` (`Bumi Manusia`, stok 5), mendaftarkan anggota `'A-001'` dan `'A-002'`, lalu menjalankan 7 skenario pengujian peminjaman di dalam `try-catch (PerpustakaanException $e)`. Selanjutnya fungsi `createReport()` mengekspor hasil ke `laporan_buku.txt` menggunakan `fopen()`/`fwrite()` dan memastikan *file handle* selalu ditutup secara aman melalui blok `finally`.

**Bukti Eksekusi (Screenshot):**
![SS Main.php](Dokumentasi/mainphp.png)

### 2.9. File Pendukung Proyek (`Anggota.php`, `Buku.php`, `Jurusan.php`, `Mahasiswa.php`)
**Penjelasan Kode:**
> Kelas model pada namespace `Perpustakaan\Model`: `Anggota.php` (mewarisi `Jurusan` serta memanfaatkan `Carbon\Carbon` untuk pengecekan masa keanggotaan 3 tahun), `Buku.php` (komposisi dengan kelas `Bab` berproperti `readonly`), `Jurusan.php` (agregasi terhadap objek `Mahasiswa`), dan `Mahasiswa.php` (kelas `final` berproperti `readonly` dengan constructor property promotion).

**Bukti Eksekusi (Screenshot):**
- **Model (`Anggota.php`)**:
![SS Anggota.php](Dokumentasi/anggotaphp.png)
- **Model (`Buku.php`)**:
![SS Buku.php](Dokumentasi/bukuphp.png)
- **Model (`Jurusan.php`)**:
![SS Jurusan.php](Dokumentasi/jurusanphp.png)
- **Model (`Mahasiswa.php`)**:
![SS Mahasiswa.php](Dokumentasi/mahasiswaphp.png)

### Output
**Output Program:**
![Output PHP](Dokumentasi/outputphp.png)

---

## 3. Kesimpulan
> Praktikum Pertemuan 10 ini menunjukkan pentingnya *exception handling* dan pemrograman defensif baik di Java maupun PHP. Mengubah percabangan `if-else` bersarang menjadi *guard clause* yang melempar *custom exception* pembawa data (seperti `idAnggota`, `isbn`, `judul`, dan `batas`) membuat alur logika layanan jauh lebih bersih, mudah dibaca, dan informatif bagi pemanggil dibandingkan sekadar mengembalikan `false`. Selain itu, penggunaan *try-with-resources* pada Java (`PrintWriter` & `FileWriter`) dan blok `finally` pada PHP (`fclose()`) menjamin sumber daya berkas `laporan_buku.txt` selalu ditutup dengan aman, sementara kepatuhan penamaan berkas terhadap nama kelas pada PHP menjadi kunci agar autoloading PSR-4 Composer berjalan tanpa galat.