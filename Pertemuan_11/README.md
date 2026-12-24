# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Naufalino Ahmad Saputra |
| **NPM** | 4525210139 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | 11 - Collections, Generics, dan Operasi Fungsional |
| **Tanggal** | Kamis, 12 November 2026 |

---

## 1. Implementasi Java

### 1.1. File: `Buku.java`
**Penjelasan Kode:**
> Kelas model pada `package id.ac.univpancasila.perpustakaan.model` yang kini dilengkapi atribut `private final String penulis` beserta *getter* `getPenulis()`. Tetap menerapkan validasi eksemplar negatif pada konstruktor, komposisi dengan *nested class* `Buku.Bab` yang mengembalikan salinan tak-berubah (`List.copyOf(this.bab)`), serta pembaruan format `toString()` agar turut menampilkan nama penulis.

**Bukti Eksekusi (Screenshot):**
![SS Buku.java](Dokumentasi/bukujava.png)

### 1.2. File: `Repository.java`
**Penjelasan Kode:**
> Kelas generik `Repository<T>` pada `package id.ac.univpancasila.perpustakaan.repository` yang menyimpan data di dalam `LinkedHashMap<String, T>` dan menerima `Function<T, String> pengambilKunci` pada konstruktornya agar terlepas dari tipe konkret objek. Menyediakan empat operasi utama: `simpan(T item)`, `cariById(String id)` yang mengembalikan `Optional<T>` (`Optional.ofNullable`), `cariSemua()` yang mengembalikan salinan tak-berubah (`List.copyOf(data.values())`), `hapus(String id)` yang mengembalikan `boolean`, serta `jumlah()`.

**Bukti Eksekusi (Screenshot):**
![SS Repository.java](Dokumentasi/repositoryjava.png)

### 1.3. File: `LibraryService.java`
**Penjelasan Kode:**
> Kelas layanan yang kini mengelola data buku menggunakan `Repository<Buku>` dengan *method reference* `Buku::getNomorInduk` sebagai pengambil kunci. Method `pinjam()` memanfaatkan `Optional.orElseThrow()` untuk melempar `BukuTidakDitemukanException` serta `Map.merge(idAnggota, 1, Integer::sum)` untuk memperbarui jumlah pinjaman. Selain itu, ditambahkan tiga operasi berbasis **Java Stream API**:
> - `getBukuTersedia()`: menyaring buku berstok `> 0` menggunakan `filter(Buku::tersedia)`.
> - `getSemuaJudulDigabung()`: memetakan judul buku dengan `map(Buku::getJudul)` lalu menggabungkannya dengan `Collectors.joining(", ")`.
> - `getJumlahBukuPerPenulis()`: mengelompokkan dan menghitung jumlah judul per penulis menggunakan `Collectors.groupingBy(Buku::getPenulis, Collectors.counting())`.

**Bukti Eksekusi (Screenshot):**
![SS LibraryService.java](Dokumentasi/libraryservicejava.png)

### 1.4. File: `PerpustakaanService.java`
**Penjelasan Kode:**
> Memperbarui method `tambahBuku()` agar turut meminta input `penulis` (dengan nilai bawaan `"Tidak Diketahui"` jika dikosongkan). Menambahkan method `tampilkanLaporanFungsional(LibraryService libService)` yang menampilkan hasil ketiga operasi Stream API dari `LibraryService` (daftar buku tersedia, gabungan semua judul, dan jumlah judul per penulis) menggunakan ekspresi lambda `forEach`.

**Bukti Eksekusi (Screenshot):**
![SS PerpustakaanService.java](Dokumentasi/perpustakaanservicejava.png)

### 1.5. File: `Main.java`
**Penjelasan Kode:**
> Titik masuk aplikasi interaktif yang diperbarui dengan menu baru `4. Lihat Laporan Fungsional` (rentang pilihan `0-4`) untuk memanggil `PerpustakaanService.tampilkanLaporanFungsional(libService)`. Saat keluar (`0`), program tetap mengekspor rekap buku ke `laporan_buku.txt` menggunakan *try-with-resources*.

**Bukti Eksekusi (Screenshot):**
![SS Main.java](Dokumentasi/Mainjava.png)

### 1.6. File: `RepositoryTest.java` *(Unit Test JUnit 5)*
**Penjelasan Kode:**
> Berkas *unit testing* pada `src/test/java/id/ac/univpancasila/perpustakaan/repository/` menggunakan JUnit Jupiter (`@BeforeEach`, `@Test`, `@DisplayName`). Mencakup **9 skenario pengujian**:
> 1. `simpanLaluTemukan()` — memastikan item yang disimpan dapat ditemukan lewat `Optional`.
> 2. `cariYangTidakAda()` — memastikan ID yang tidak ada mengembalikan `Optional.empty()`.
> 3. `hapusItem()` — memastikan item yang dihapus mengembalikan `true` dan tidak lagi ditemukan.
> 4. `repositoryKosong()` — memastikan repository baru berisi nol item.
> 5. `koleksiTidakBocor()` — memastikan pemanggilan `.add()` pada hasil `cariSemua()` melempar `UnsupportedOperationException`.
> 6. `simpanKunciSamaMenimpaData()` — memastikan kunci duplikat menimpa data lama tanpa menambah jumlah item.
> 7. `hapusItemTidakAdaMengembalikanFalse()` — memastikan penghapusan ID tidak ada mengembalikan `false`.
> 8. `exceptionPinjamBukuTidakAda()` — memverifikasi `LibraryService.pinjam()` melempar `BukuTidakDitemukanException`.
> 9. `exceptionPinjamAnggotaTidakAda()` — memverifikasi `LibraryService.pinjam()` melempar `AnggotaTidakDitemukanException`.

**Bukti Eksekusi (Screenshot):**
![SS RepositoryTest.java](Dokumentasi/repositorytestjava.png)

### 1.7. File Konfigurasi: `pom.xml`
**Penjelasan Kode:**
> Menambahkan dependensi pengujian `org.junit.jupiter:junit-jupiter:5.11.3` (`<scope>test</scope>`) serta plugin `maven-surefire-plugin:3.5.2` agar *unit test* dapat dijalankan dengan perintah `mvn test`. Tetap mempertahankan `exec-maven-plugin:3.5.0` yang mengarah ke `id.ac.univpancasila.perpustakaan.Main`.

**Bukti Eksekusi (Screenshot):**
![SS pom.xml](Dokumentasi/pomxml.png)

### Perintah Eksekusi & Output
```bash
mvn clean compile
mvn test
mvn exec:java
```

**Output Program & Pengujian:**

- **Output :**
![Output Java](Dokumentasi/outputjava.png)

---

## 2. Implementasi PHP

### 2.1. File: `Buku.php`
**Penjelasan Kode:**
> Kelas `final class Buku` pada namespace `Perpustakaan\Model` yang dilengkapi properti `private readonly string $penulis` dan getter `getPenulis()`, serta komposisi dengan `final class Bab` berproperti `readonly`. Format `__toString()` kini turut mencetak nama penulis.

**Bukti Eksekusi (Screenshot):**
![SS Buku.php](Dokumentasi/bukuphp.png)

### 2.2. File: `KoleksiBuku.php`
**Penjelasan Kode:**
> Berkas repositori koleksi buku pada `src/Repository/KoleksiBuku.php` yang dirancang untuk menggantikan array mentah di `LibraryService` dengan method `simpan()`, `cariByIsbn()`, `semua()`, serta operasi fungsional (`filter()`, `map()`, `kelompokkan()`, dan `jumlahkan()`) serta mengimplementasikan `Countable` agar kompatibel dengan `count()`. *Catatan:* pada arsip `Pertemuan_11.zip`, isi berkas `src/Repository/KoleksiBuku.php` masih tertukar/terduplikasi dengan isi `src/Model/Buku.php` (namespace `Perpustakaan\Model`), sehingga perlu diperbaiki menjadi `namespace Perpustakaan\Repository; class KoleksiBuku implements \Countable`.

**Bukti Eksekusi (Screenshot):**
![SS KoleksiBuku.php](Dokumentasi/koleksibukuphp.png)

### 2.3. File: `LibraryService.php`
**Penjelasan Kode:**
> Kelas layanan pada namespace `Perpustakaan\Service` yang kini menggunakan `KoleksiBuku` sebagai penyimpanan internal buku. Menambahkan tiga method berbasis operasi fungsional:
> - `getBukuTersedia(): array` — menggunakan `$this->koleksiBuku->filter(fn(Buku $b) => $b->tersedia())->semua()`.
> - `getSemuaJudulDigabung(): string` — menggunakan `$this->koleksiBuku->map(fn(Buku $b) => $b->getJudul())` lalu `implode(", ", $daftarJudul)`.
> - `getJumlahBukuPerPenulis(): array` — menggunakan `$this->koleksiBuku->kelompokkan(fn(Buku $b) => $b->getPenulis())` lalu menghitung jumlah buku tiap penulis dengan `count()`.

**Bukti Eksekusi (Screenshot):**
![SS LibraryService.php](Dokumentasi/libraryservicephp.png)

### 2.4. File: `PerpustakaanService.php`
**Penjelasan Kode:**
> Menambahkan static method `tampilkanLaporanFungsional(LibraryService $libService): void` untuk mencetak daftar buku tersedia beserta sisa stoknya, gabungan semua judul buku, dan jumlah judul buku per penulis.

**Bukti Eksekusi (Screenshot):**
![SS PerpustakaanService.php](Dokumentasi/perpustakaanservicephp.png)

### 2.5. File: `KoleksiBukuTest.php` *(Unit Test PHPUnit)*
**Penjelasan Kode:**
> Berkas *unit testing* pada `tests/Repository/KoleksiBukuTest.php` menggunakan `PHPUnit\Framework\TestCase` dengan `setUp()` untuk inisialisasi ulang `KoleksiBuku` sebelum setiap pengujian. Mencakup **10 skenario pengujian**:
> 1. `testItemYangDisimpanDapatDitemukanKembali()`
> 2. `testMencariIsbnYangTidakAdaMengembalikanNull()`
> 3. `testKoleksiBaruBerisiNolItem()` — memanfaatkan `Countable` (`assertCount(0, ...)`).
> 4. `testFilterHanyaMengembalikanYangLolosPredikat()`
> 5. `testJumlahkanMenghitungTotalDenganBenar()`
> 6. `testSimpanBukuDenganIsbnSamaAkanMenimpaDataLama()`
> 7. `testMapMengubahBentukDataDenganBenar()`
> 8. `testKelompokkanMemisahkanBerdasarkanPenulis()`
> 9. `testExceptionPinjamBukuTidakAda()` — memverifikasi `BukuTidakDitemukanException` dengan `$this->expectException(...)`.
> 10. `testExceptionPinjamAnggotaTidakTerdaftar()` — memverifikasi `AnggotaTidakDitemukanException`.

**Bukti Eksekusi (Screenshot):**
![SS KoleksiBukuTest.php](Dokumentasi/koleksibukutestphp.png)

### 2.6. File: `Main.php`
**Penjelasan Kode:**
> Skrip utama yang menambahkan buku `'111'` (`Laskar Pelangi`, `Andrea Hirarta`, stok 1) dan `'222'` (`Bumi Manusia`, `Pramoedya`, stok 5), menjalankan 7 skenario peminjaman, memanggil `$perpusService->tampilkanLaporanFungsional($s)`, lalu mengekspor `laporan_buku.txt` melalui `createReport($s)` dengan penutupan file aman di blok `finally`.

**Bukti Eksekusi (Screenshot):**
![SS Main.php](Dokumentasi/Mainphp.png)

### Perintah Eksekusi & Output
```bash
composer require --dev phpunit/phpunit
./vendor/bin/phpunit tests
php main.php
```

**Output Program & Pengujian:**
- **Output PHPUnit :**
![Output PHPUnit](Dokumentasi/outputphp2.png
)

- **Output `php main.php`:**
![Output PHP](Dokumentasi/outputphp.png)

---

## 3. Kesimpulan
> Praktikum Pertemuan 11 ini memperlihatkan bagaimana penerapan **Generics**, **Collections**, dan **operasi fungsional** membuat arsitektur aplikasi perpustakaan jauh lebih rapi dan teruji di Java maupun PHP. Di Java, kelas generik `Repository<T>` yang dikombinasikan dengan `Optional<T>`, `List.copyOf()`, dan Stream API (`filter`, `map`, `groupingBy`, `counting`, `joining`) mencegah kebocoran referensi serta menyederhanakan agregasi data. Di PHP, pola serupa diwujudkan melalui `KoleksiBuku` dengan *arrow function* dan antarmuka `Countable`. Selain itu, penulisan *unit test* menggunakan JUnit 5 dan PHPUnit memastikan setiap perilaku repositori maupun *custom exception* terverifikasi secara otomatis.