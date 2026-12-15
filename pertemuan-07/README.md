# Pertemuan 7 (P7) - Pemrosesan Formulir dengan PHP, Validasi Sisi Peladen, dan PRG

|               |                                                              |
| ------------- | ------------------------------------------------------------ |
| Nama          | Selsen Aldiansyah                                            |
| NIM           | 2611500073                                                   |
| Program Studi | Teknik Informatika                                           |
| Mata Kuliah   | Pemrograman Web Dasar (IS205)                                |
| Semester      | Gasal 2026/2027                                              |
| Repositori    | https://github.com/2611500073-star/2611500073-PWD-TI1J-26270 |

## 1. Deskripsi

P7 melanjutkan artefak P6 (`pertemuan-06`) menjadi aplikasi formulir yang dapat menerima, memvalidasi, dan memproses masukan pengguna di sisi peladen menggunakan PHP. Materi yang dikerjakan: metode GET dan POST, validasi, normalisasi, dan sanitasi data, pengamanan keluaran HTML dengan `htmlspecialchars()`, session, dan pola Post-Redirect-Get (PRG). Artefak P6 tidak diubah; pengembangan dilakukan pada salinannya di `pertemuan-07`.

## 2. Lingkungan Pengembangan

| Komponen | Versi                |
| -------- | -------------------- |
| Laragon  | 2026 v8.7.0 (260814) |
| PHP      | 8.3.33               |
| Apache   | 2.4.68               |
| Editor   | Visual Studio Code   |
| Peramban | Google Chrome        |

## 3. Struktur Direktori

```
pertemuan-07/
├── img/
│   └── selsen.jpg
├── index.php
├── indexGet.php
├── README.md
├── script.js
└── style.css
```

## 4. Cara Menjalankan

1. Buka Laragon, klik **Start All**, dan pastikan Apache berjalan.
2. Pastikan folder proyek berada di dalam document root Laragon (`C:\laragon\www\`).
3. Buka alamat berikut di peramban:
   - Halaman utama (POST): `http://localhost/pwd/2627o/ti1j/2611500073-PWD-TI1J-26270/pertemuan-07/`
   - Demonstrasi GET: `http://localhost/pwd/2627o/ti1j/2611500073-PWD-TI1J-26270/pertemuan-07/indexGet.php`

## 5. Tahapan Pengembangan dan Hasil Pengujian

### B. Persiapan Baseline

| Tahap | Pekerjaan                                                                                                         | Hasil                                                         |
| ----- | ----------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------- |
| B.1   | Artefak `pertemuan-06` disalin ke `pertemuan-07` (`index.php`, `style.css`, `script.js`, `img/`)                  | Berkas lengkap tersedia di `pertemuan-07`                     |
| B.2   | Halaman `pertemuan-07` dibuka melalui localhost                                                                   | Berhasil, tampilan sama dengan P6                             |
| B.3   | Memeriksa elemen formulir (`name`, `method`, `action`) di `index.php` dan `event.preventDefault()` di `script.js` | Elemen formulir dan penanganan event `submit` teridentifikasi |

### C. Metode GET

| Tahap | Pekerjaan                                                                                         | Hasil                                                                                                                              |
| ----- | ------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------- |
| C.3   | Menambah kode `$_GET['nama']` di `index.php`, diuji lewat URL `?nama=Andi` dan `?nama=Budi Anduk` | Nama tampil sesuai parameter; tanpa parameter tidak ada nilai atau peringatan                                                      |
| C.4   | Menambah `contactForm.submit();` di `script.js`, formulir dikirim dengan GET                      | Data valid terkirim, parameter tampil di URL setelah `?` dipisahkan `&`; data tidak valid ditolak dengan pesan validasi JavaScript |

### D. Perbandingan GET dan POST

GET mengirim data lewat parameter URL, sedangkan POST lewat request body. Karena formulir Kontak mengirim data untuk diproses peladen, formulir utama P7 menggunakan POST. POST tidak otomatis membuat data aman atau terenkripsi; perlindungan selama transmisi memerlukan HTTPS.

### E. Pemrosesan POST

| Tahap | Pekerjaan                                                                                                              | Hasil                                                                                                                         |
| ----- | ---------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------- |
| E.1   | `index.php` disalin menjadi `indexGet.php` (`action="indexGet.php"`, `method="get"`)                                   | `indexGet.php` dapat dibuka, formulir terkirim dengan parameter di URL                                                        |
| E.2   | Formulir utama diubah menjadi `method="post"`                                                                          | Ctrl+U menunjukkan `method="post"`; tampilan formulir tetap tersedia                                                          |
| E.3   | Membaca `$_POST['nama']`                                                                                               | Nama tampil di halaman, nilai input tidak muncul di URL                                                                       |
| E.4   | Membaca input lain dengan `??`, checkbox diubah menjadi `minat[]`, selector `script.js` mencakup `minat` dan `minat[]` | Validasi JavaScript mengenali satu atau dua topik, menolak jika tidak ada topik dipilih, di `index.php` maupun `indexGet.php` |

### F. Validasi, Normalisasi, Sanitasi, dan Keluaran Aman

| Tahap       | Pekerjaan                                                                                         | Hasil                                                                                                                                             |
| ----------- | ------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------- |
| F.2         | Pemeriksaan kelengkapan data dengan `trim()` dan `$pesanKesalahan`                                | Berhasil                                                                                                                                          |
| F.3         | `filter_var()` untuk semester (1 sampai 14) dan email                                             | Berhasil, "Format email tidak valid." muncul untuk `bukan-email`                                                                                  |
| F.4         | `in_array()` untuk jenis pesan, program studi, dan minat                                          | Berhasil                                                                                                                                          |
| F.5         | Normalisasi `trim((string) ...)` ditempatkan sebelum validasi                                     | Berhasil                                                                                                                                          |
| F.6 tahap 1 | Menampilkan `$pesanKesalahan` setelah judul Kontak; `script.js` dinonaktifkan sementara untuk uji | Formulir kosong menampilkan seluruh pesan kesalahan; tanpa minat muncul "Minat wajib dipilih minimal satu."; `script.js` sudah diaktifkan kembali |
| F.6 tahap 2 | Menampilkan data yang diterima dengan `htmlspecialchars()` dan `nl2br()`                          | Semua data tampil; teks `<b>Mahasiswa</b>` tampil sebagai teks biasa, tidak menjadi huruf tebal                                                   |

### G. Session dan PRG

| Tahap | Pekerjaan                                                                                                                                                                                                  | Hasil                                                                                                                  |
| ----- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- |
| G.1   | `session_start()` di baris awal `index.php`                                                                                                                                                                | Berhasil tanpa galat                                                                                                   |
| G.2   | Data dan pesan kesalahan disimpan ke `$_SESSION`, lalu `header('Location: index.php'); exit;`, data dibaca kembali dari session, `unset()` untuk pesan kesalahan, kondisi tampilan menjadi `!empty($nama)` | Berhasil                                                                                                               |
| G.3   | Kirim formulir dengan data valid lalu muat ulang dengan Ctrl+Shift+R                                                                                                                                       | Setelah pengalihan, data tampil di "Data yang Diterima Peladen" dan muat ulang tidak meminta pengiriman ulang formulir |

## 6. Galat dan Perbaikan

Tidak ditemukan kendala selama praktik P7. Seluruh langkah modul dijalankan sesuai petunjuk dan hasilnya sesuai yang diharapkan.

## 7. Riwayat Git

| No  | Pesan commit                                                                   |
| --- | ------------------------------------------------------------------------------ |
| 1   | menyalin artefak pertemuan-06 ke pertemuan-07 untuk digunakan sebagai baseline |
| 2   | menguji localhost pertemuan-07 dengan hasil sama dengan pertemuan-06           |
| 3   | mempelajari penggunaan parameter GET                                           |
| 4   | mempraktikkan pengiriman formulir GET                                          |
| 5   | menyimpan demonstrasi formulir GET                                             |
| 6   | mengubah formulir utama menjadi POST                                           |
| 7   | menerima data formulir menggunakan POST                                        |
| 8   | menyesuaikan pembacaan input dan validasi formulir                             |
| 9   | menampilkan pesan kesalahan validasi PHP                                       |
| 10  | mengamankan keluaran data formulir                                             |
| 11  | menerapkan session dan pola PRG                                                |

## 8. Batasan P7

P7 tidak mencakup penyimpanan data formulir ke basis data. Pembahasan selanjutnya mengikuti RPS untuk pertemuan berikutnya.
