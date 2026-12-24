# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Naufalino Ahmad Saputra |
| **NPM** | 4525210139 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | 12 - Prinsip SOLID, Design Pattern (Strategy & Factory), dan Dependency Injection |
| **Tanggal** | Kamis, 19 November 2026 |

---

## 1. Implementasi Java

### 1.1. File: `AturanDenda.java` *(Interface / Strategy Pattern)*
**Penjelasan Kode:**
> Antarmuka (*interface*) pada `package id.ac.univpancasila.perpustakaan.denda` yang menjadi kontrak strategi perhitungan denda keterlambatan pengembalian buku. Dengan memisahkan aturan denda ke dalam *interface*, sistem menerapkan prinsip **Open/Closed Principle (OCP)** sehingga jenis denda baru dapat ditambahkan tanpa mengubah kode layanan utama.

**Bukti Eksekusi (Screenshot):**
![SS AturanDenda.java](Dokumentasi/AturanDendajava.png)

### 1.2. File: `DendaMahasiswa.java`, `DendaDosen.java`, `DendaAlumni.java`, & `DendaBebas.java`
**Penjelasan Kode:**
> Keempat kelas implementasi konkret dari *interface* `AturanDenda` yang merepresentasikan skema perhitungan denda berbeda untuk setiap kategori anggota perpustakaan (Mahasiswa, Dosen, Alumni, dan Bebas Denda).

**Bukti Eksekusi (Screenshot):**
- **`DendaMahasiswa.java`:**
![SS DendaMahasiswa.java](Dokumentasi/DendaMahasiswajava.png)
- **`DendaDosen.java`:**
![SS DendaDosen.java](Dokumentasi/DendaDosenjava.png)
- **`DendaAlumni.java`:**
![SS DendaAlumni.java](Dokumentasi/DendaAlumnijava.png)
- **`DendaBebas.java`:**
![SS DendaBebas.java](Dokumentasi/DendaBebasjava.png)

### 1.3. File: `AturanDendaFactory.java` *(Factory Pattern)*
**Penjelasan Kode:**
> Kelas *factory* yang bertanggung jawab membuat dan mengembalikan objek strategi `AturanDenda` yang sesuai berdasarkan tipe/kategori anggota perpustakaan, sehingga kode pemanggil tidak perlu melakukan instansiasi langsung (`new`) terhadap kelas-kelas konkret.

**Bukti Eksekusi (Screenshot):**
![SS AturanDendaFactory.java](Dokumentasi/AturanDendaFactoryjava.png)

### 1.4. File: `BookRepository.java`, `InMemoryBookRepository.java`, & `Repository.java`
**Penjelasan Kode:**
> `BookRepository.java` adalah *interface* abstraksi repositori buku untuk menerapkan **Dependency Inversion Principle (DIP)**, sehingga `LibraryService` bergantung pada abstraksi bukan implementasi konkret. `InMemoryBookRepository.java` merupakan implementasi penyimpanannya di dalam memori, berdampingan dengan kelas generik `Repository.java`.

**Bukti Eksekusi (Screenshot):**
- **`BookRepository.java`:**
![SS BookRepository.java](Dokumentasi/BookRepositoryjava.png)
- **`InMemoryBookRepository.java`:**
![SS InMemoryBookRepository.java](Dokumentasi/InMemoryBookRepositoryjava.png)
- **`Repository.java`:**
![SS Repository.java](Dokumentasi/Repositoryjava.png)

### 1.5. File: `LibraryService.java`, `LibraryServiceKotor.java`, & `PerpustakaanService.java`
**Penjelasan Kode:**
> `LibraryService.java` merupakan kelas layanan utama yang diperbarui agar mendukung **Dependency Injection** melalui abstraksi `BookRepository` serta memanfaatkan strategi `AturanDenda`. `PerpustakaanService.java` menangani interaksi konsol dan laporan fungsional, sementara `LibraryServiceKotor.java` disertakan sebagai referensi perbandingan kode sebelum refactoring.

**Bukti Eksekusi (Screenshot):**
- **`LibraryService.java`:**
![SS LibraryService.java](Dokumentasi/LibraryServicejava.png)
- **`LibraryServiceKotor.java`:**
![SS LibraryServiceKotor.java](Dokumentasi/LibraryServiceKotorjava.png)
- **`PerpustakaanService.java`:**
![SS PerpustakaanService.java](Dokumentasi/PerpustakaanServicejava.png)

### 1.6. File Exception Domain
**Penjelasan Kode:**
> Hierarki *custom exception* perpustakaan yang diturunkan dari `PerpustakaanException` untuk menangani kesalahan domain secara spesifik dan informatif.

**Bukti Eksekusi (Screenshot):**
- **`PerpustakaanException.java`:**
![SS PerpustakaanException.java](Dokumentasi/PerpustakaanExceptionjava.png)
- **`AnggotaTidakDitemukanException.java`:**
![SS AnggotaTidakDitemukanException.java](Dokumentasi/AnggotaTidakDitemukanExceptionjava.png)
- **`BatasPinjamTerlampauiException.java`:**
![SS BatasPinjamTerlampauiException.java](Dokumentasi/BatasPinjamTerlampauiExceptionjava.png)
- **`BukuSedangDipinjamException.java`:**
![SS BukuSedangDipinjamException.java](Dokumentasi/BukuSedangDipinjamExceptionjava.png)
- **`BukuTidakDitemukanException.java`:**
![SS BukuTidakDitemukanException.java](Dokumentasi/BukuTidakDitemukanExceptionjava.png)

### 1.7. File Model (`Anggota.java`, `Buku.java`, & `Jurusan.java`)
**Penjelasan Kode:**
> Kelas model domain perpustakaan yang mencakup entitas buku (`Buku.java`), jurusan (`Jurusan.java`), dan anggota (`Anggota.java`).

**Bukti Eksekusi (Screenshot):**
- **`Anggota.java`:**
![SS Anggota.java](Dokumentasi/Anggotajava.png)
- **`Buku.java`:**
![SS Buku.java](Dokumentasi/Bukujava.png)
- **`Jurusan.java`:**
![SS Jurusan.java](Dokumentasi/jurusanjava.png)

### 1.8. File: `Main.java`
**Penjelasan Kode:**
> Titik masuk (*entry point*) aplikasi yang merangkai dependensi (`InMemoryBookRepository`, `LibraryService`, dan `AturanDendaFactory`), menjalankan menu interaktif perpustakaan, serta mengekspor laporan daftar buku ke `laporan_buku.txt`.

**Bukti Eksekusi (Screenshot):**
![SS Main.java](Dokumentasi/mainjava.png)

### 1.9. File Pengujian: `RepositoryTest.java` & `LibraryServiceTest.java`
**Penjelasan Kode:**
> Unit test JUnit 5 pada `src/test/java/id/ac/univpancasila/perpustakaan/`. `RepositoryTest.java` menguji operasi dasar repositori dan skenario exception, sedangkan `LibraryServiceTest.java` menguji integrasi `LibraryService` termasuk menggunakan *stub/fake* repositori (`FailingBookRepository`) untuk memastikan ketergantungan pada abstraksi `BookRepository` bekerja dengan baik.

**Bukti Eksekusi (Screenshot):**
- **`RepositoryTest.java`:**
![SS RepositoryTest.java](Dokumentasi/repositorytestjava.png)
- **`LibraryServiceTest.java`:**
![SS LibraryServiceTest.java](Dokumentasi/LibraryServicetestjava.png)

### Perintah Eksekusi & Output
```bash
mvn clean compile
mvn test
mvn exec:java
```

**Output Program & Pengujian:**
- **Output 1:**
![Output Java 1](Dokumentasi/outputjava1.png)
- **Output 2:**
![Output Java 2](Dokumentasi/outputjava2.png)

---

## 2. Implementasi PHP

### 2.1. File: `AturanDenda.php` *(Interface / Strategy Pattern)*
**Penjelasan Kode:**
> Antarmuka pada namespace `Perpustakaan\Denda` sebagai kontrak strategi perhitungan denda keterlambatan buku, memungkinkan penambahan jenis denda baru tanpa memodifikasi `LibraryService`.

**Bukti Eksekusi (Screenshot):**
![SS AturanDenda.php](Dokumentasi/AturanDendaphp.png)

### 2.2. File: `DendaMahasiswa.php`, `DendaDosen.php`, `DendaAlumni.php`, & `DendaBebas.php`
**Penjelasan Kode:**
> Empat kelas implementasi konkret dari antarmuka `AturanDenda` untuk masing-masing kategori peminjam (Mahasiswa, Dosen, Alumni, dan Bebas Denda).

**Bukti Eksekusi (Screenshot):**
- **`DendaMahasiswa.php`:**
![SS DendaMahasiswa.php](Dokumentasi/dendamahasiswaphp.png)
- **`DendaDosen.php`:**
![SS DendaDosen.php](Dokumentasi/dendadosenphp.png)
- **`DendaAlumni.php`:**
![SS DendaAlumni.php](Dokumentasi/DendaAlumniphp.png)
- **`DendaBebas.php`:**
![SS DendaBebas.php](Dokumentasi/dendabebasphp.png)

### 2.3. File: `AturanDendaFactory.php` *(Factory Pattern)*
**Penjelasan Kode:**
> Kelas *factory* pada namespace `Perpustakaan\Denda` untuk memproduksi objek implementasi `AturanDenda` sesuai kategori anggota yang diminta.

**Bukti Eksekusi (Screenshot):**
![SS AturanDendaFactory.php](Dokumentasi/AturanDendaFactoryphp.png)

### 2.4. File: `BookRepository.php`, `InMemoryBookRepository.php`, & `KoleksiBuku.php`
**Penjelasan Kode:**
> Abstraksi repositori buku (`BookRepository.php`) beserta implementasi penyimpanannya di memori (`InMemoryBookRepository.php`) untuk menerapkan *Dependency Inversion Principle*, berdampingan dengan `KoleksiBuku.php` sebagai koleksi fungsional buku.

**Bukti Eksekusi (Screenshot):**
- **`BookRepository.php`:**
![SS BookRepository.php](Dokumentasi/BookRepositoryphp.png)
- **`InMemoryBookRepository.php`:**
![SS InMemoryBookRepository.php](Dokumentasi/InMemoryBookRepositoryphp.png)
- **`KoleksiBuku.php`:**
![SS KoleksiBuku.php](Dokumentasi/koleksibukuphp.png)

### 2.5. File: `LibraryService.php`, `LibraryServiceKotor.php`, & `PerpustakaanService.php`
**Penjelasan Kode:**
> `LibraryService.php` menerima abstraksi repositori buku (*Dependency Injection*) sehingga mudah diuji dan diganti implementasinya. `PerpustakaanService.php` menampilkan laporan fungsional, dan `LibraryServiceKotor.php` menjadi referensi kode sebelum refactoring.

**Bukti Eksekusi (Screenshot):**
- **`LibraryService.php`:**
![SS LibraryService.php](Dokumentasi/LibraryServicephp.png)
- **`LibraryServiceKotor.php`:**
![SS LibraryServiceKotor.php](Dokumentasi/LibraryServiceKotorphp.png)
- **`PerpustakaanService.php`:**
![SS PerpustakaanService.php](Dokumentasi/PerpustakaanServicephp.png)

### 2.6. File Exception Domain
**Penjelasan Kode:**
> Hierarki *custom exception* pada namespace `Perpustakaan\Exception` untuk menangani kesalahan domain perpustakaan secara spesifik.

**Bukti Eksekusi (Screenshot):**
- **`PerpustakaanException.php`:**
![SS PerpustakaanException.php](Dokumentasi/PerpustakaanExceptionphp.png)
- **`AnggotaTidakDitemukanException.php`:**
![SS AnggotaTidakDitemukanException.php](Dokumentasi/AnggotaTidakDitemukanExceptionphp.png)
- **`BatasPinjamTerlampauiException.php`:**
![SS BatasPinjamTerlampauiException.php](Dokumentasi/BatasPinjamTerlampauiExceptionphp.png)
- **`BukuSedangDipinjamException.php`:**
![SS BukuSedangDipinjamException.php](Dokumentasi/BukuSedangDipinjamExceptionphp.png)
- **`BukuTidakDitemukanException.php`:**
![SS BukuTidakDitemukanException.php](Dokumentasi/BukuTidakDitemukanExceptionphp.png)

### 2.7. File Model (`Anggota.php`, `Buku.php`, `Jurusan.php`, & `Mahasiswa.php`)
**Penjelasan Kode:**
> Kelas model pada namespace `Perpustakaan\Model` yang mendukung entitas anggota, buku, jurusan, dan mahasiswa.

**Bukti Eksekusi (Screenshot):**
- **`Anggota.php`:**
![SS Anggota.php](Dokumentasi/anggotaphp.png)
- **`Buku.php`:**
![SS Buku.php](Dokumentasi/bukuphp.png)
- **`Jurusan.php`:**
![SS Jurusan.php](Dokumentasi/jurusanphp.png)
- **`Mahasiswa.php`:**
![SS Mahasiswa.php](Dokumentasi/mahasiswaphp.png)

### 2.8. File: `Main.php`
**Penjelasan Kode:**
> Skrip utama yang menginisialisasi dependensi, menjalankan skenario peminjaman, menampilkan laporan fungsional, dan mengekspor hasil ke `laporan_buku.txt`.

**Bukti Eksekusi (Screenshot):**
![SS Main.php](Dokumentasi/mainphp.png)

### 2.9. File Pengujian: `KoleksiBukuTest.php` & `LibraryServiceTest.php`
**Penjelasan Kode:**
> Suite pengujian PHPUnit pada folder `tests/Repository/` yang memverifikasi perilaku `KoleksiBuku`, *custom exception*, serta fungsionalitas `LibraryService` secara terisolasi.

**Bukti Eksekusi (Screenshot):**
- **`KoleksiBukuTest.php`:**
![SS KoleksiBukuTest.php](Dokumentasi/koleksibukutestphp.png)
- **`LibraryServiceTest.php`:**
![SS LibraryServiceTest.php](Dokumentasi/LibraryServicetestphp.png)

### Perintah Eksekusi & Output
```bash
./vendor/bin/phpunit tests
php Main.php
```

**Output Program & Pengujian:**
- **Output PHP:**
![Output PHP](Dokumentasi/outputphp.png)

---

## 3. Kesimpulan
> Praktikum Pertemuan 12 ini menerapkan prinsip desain berorientasi objek (**SOLID**) dan *design pattern* (**Strategy** & **Factory**) secara paralel di Java dan PHP. Pemisahan aturan denda melalui antarmuka `AturanDenda` dan kelas `AturanDendaFactory` membuat sistem mudah diperluas tanpa mengubah logika inti (*Open/Closed Principle*). Sementara itu, penerapan abstraksi `BookRepository` dengan *Dependency Injection* pada `LibraryService` membuat arsitektur aplikasi jauh lebih fleksibel dan mudah diuji menggunakan *unit test* (JUnit 5 dan PHPUnit) melalui *fake/stub repository*.