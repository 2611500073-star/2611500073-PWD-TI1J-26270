# Pertemuan 6 (P6) - PHP Dasar dan Pemrograman Sisi Peladen

|               |                                                              |
| ------------- | ------------------------------------------------------------ |
| Nama          | Selsen Aldiansyah                                            |
| NIM           | 2611500073                                                   |
| Program Studi | Sistem Informasi                                             |
| Mata Kuliah   | Pemrograman Web Dasar (IS205)                                |
| Semester      | Gasal 2026/2027                                              |
| Repositori    | https://github.com/2611500073-star/2611500073-PWD-TI1J-26270 |

## 1. Deskripsi

P6 melanjutkan artefak P5 (HTML, CSS, JavaScript) dengan menerapkan PHP sebagai bahasa pemrograman sisi peladen. Halaman utama `index.html` diubah menjadi `index.php`, sedangkan `style.css`, `script.js`, dan gambar profil tetap dipertahankan dari P5.

## 2. Lingkungan Pengembangan

| Komponen | Versi                |
| -------- | -------------------- |
| Laragon  | 2026 v8.7.0 (260814) |
| PHP      | 8.3.33               |
| Apache   | 2.4.68               |
| MySQL    | 8.4.3                |
| Editor   | Visual Studio Code   |
| Peramban | Google Chrome        |

Catatan: versi Laragon berbeda dari yang ada di modul (Laragon Full 6.0, PHP 8.4.23), sehingga tampilan aplikasinya sedikit berbeda. Fungsi yang dipakai untuk praktik ini sama.

## 3. Struktur Direktori

```
pertemuan-06/
├── img/
│   └── selsen.jpg
├── index.php
├── README.md
├── script.js
└── style.css
```

## 4. Cara Menjalankan

1. Buka Laragon, lalu klik **Start All** sampai Apache berjalan.
2. Pastikan folder proyek berada di dalam document root Laragon (`C:\laragon\www\`).
3. Buka alamat berikut di peramban:

   `http://localhost/pwd/2627o/ti1j/2611500073-PWD-TI1J-26270/pertemuan-06/`

## 5. Fitur yang Diterapkan

| Bagian | Materi                             | Penerapan pada `index.php`                                                                                                          |
| ------ | ---------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------- |
| C      | Tag PHP, komentar, `echo`, `print` | Blok PHP di awal berkas, `echo` dan `print` pada konten halaman                                                                     |
| D      | Variabel, konstanta, tipe data     | `$nim`, `$namaMahasiswa`, `$semester`, `$ipk`, `$statusAktif`, `$catatanTambahan`; konstanta `NAMA_MATA_KULIAH` dan `PROFIL_GITHUB` |
| E      | Operator                           | Aritmetika (`$sisaSemester`), perbandingan (`>=`, `<=`), logika (`&&`)                                                              |
| F      | Percabangan                        | `if-elseif-else` (keterangan semester), ternary (nama prodi, status), `switch` (fokus prodi)                                        |
| G      | Perulangan                         | `for` (5 target belajar), `while` (3 nomor semester)                                                                                |
| H      | Fungsi bawaan                      | `number_format()` untuk IPK, `date("Y")` untuk footer, pemeriksaan `=== null`, sintaks `<?= ... ?>`                                 |
| I      | Formulir                           | Atribut `action` diubah dari `index.html` menjadi `index.php`                                                                       |

## 6. Hasil Pengujian

Isi kolom **Hasil** hanya setelah kamu benar-benar mengamati keluarannya di peramban.

| No  | Pengujian                              | Keluaran yang diharapkan                                                     | Hasil |
| --- | -------------------------------------- | ---------------------------------------------------------------------------- | ----- |
| 1   | Halaman dapat dibuka melalui localhost | Halaman tampil tanpa galat PHP                                               |       |
| 2   | Sumber halaman (Ctrl+U)                | Tidak ada kode `<?php` mentah                                                |       |
| 3   | Data diri (variabel dan konstanta)     | Halo, saya **Selsen Aldiansyah** ... **Pemrograman Web Dasar** ... 2026/2027 |       |
| 4   | Operator aritmetika                    | Sisa semester hingga batas: 6                                                |       |
| 5   | Operator perbandingan dan logika       | Pemeriksaan rentang semester: Sesuai rentang                                 |       |
| 6   | `$semester` diubah sementara menjadi 9 | Perlu diperiksa (setelah itu dikembalikan ke 2)                              |       |
| 7   | `if-elseif-else`                       | Semester: 2 (Semester awal)                                                  |       |
| 8   | Ternary                                | Program Studi: Sistem Informasi (SI); Status mahasiswa: Aktif                |       |
| 9   | `switch`                               | Fokus program studi: Sistem informasi dan proses bisnis                      |       |
| 10  | Perulangan `for`                       | 5 butir, dari Target belajar ke-1 sampai ke-5                                |       |
| 11  | Perulangan `while`                     | Semester 1, Semester 2, Semester 3                                           |       |
| 12  | `number_format()`                      | IPK: 3,75                                                                    |       |
| 13  | Pemeriksaan NULL                       | Catatan tambahan: Belum ada                                                  |       |
| 14  | `date("Y")` pada footer                | (c) tahun sekarang Selsen Aldiansyah [2611500073]                            |       |
| 15  | Tautan GitHub (`<?= PROFIL_GITHUB ?>`) | Mengarah ke https://github.com/2611500073-star                               |       |
| 16  | Formulir dan JavaScript dari P5        | Navigasi dan validasi formulir tetap berfungsi                               |       |

## 7. Galat dan Perbaikan

| Galat                                                                                | Penyebab                                                                           | Perbaikan                                                                                 |
| ------------------------------------------------------------------------------------ | ---------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------- |
| `404 Not Found` saat membuka `localhost/pwd/2611500073-PWD-TI1J-26270/pertemuan-06/` | Alamat tidak sesuai lokasi folder. Folder proyek berada di dalam `pwd\2627o\ti1j\` | Alamat diganti menjadi `localhost/pwd/2627o/ti1j/2611500073-PWD-TI1J-26270/pertemuan-06/` |

Tambahkan baris lain di tabel ini jika kamu menemukan galat lain saat pengujian.

## 9. Batasan P6

P6 hanya membahas dasar PHP sisi peladen. Pemrosesan formulir (GET dan POST), validasi masukan, dan session dibahas pada P7.
