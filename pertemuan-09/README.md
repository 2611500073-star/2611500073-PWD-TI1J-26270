# Pertemuan 9 (P9) - Larik (Array) dan Fungsi PHP

|             |                                                              |
| ----------- | ------------------------------------------------------------ |
| Nama        | Selsen Aldiansyah                                            |
| NIM         | 2611500073                                                   |
| Mata Kuliah | Pemrograman Web Dasar (IS205)                                |
| Semester    | Gasal 2026/2027                                              |
| Repositori  | https://github.com/2611500073-star/2611500073-PWD-TI1J-26270 |

## 1. Deskripsi

P9 melanjutkan artefak P7 (`pertemuan-07`) dengan menerapkan larik (array) dan fungsi buatan sendiri pada halaman profil dan formulir Kontak. Kode yang pada P6 dan P7 ditulis dengan variabel terpisah, `switch`, dan validasi berderet, disusun ulang menggunakan larik dan fungsi agar lebih ringkas dan terstruktur. Artefak P7 tidak diubah.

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
pertemuan-09/
├── img/
│   └── selsen.jpg
├── index.php
├── indexGet.php
├── README.md
├── script.js
└── style.css
```

## 4. Cara Menjalankan

1. Buka Laragon, klik **Start All**, pastikan Apache berjalan.
2. Pastikan proyek berada di dalam document root Laragon (`C:\laragon\www\`).
3. Buka:
   - Halaman utama: `http://localhost/pwd/2627o/ti1j/2611500073-PWD-TI1J-26270/pertemuan-09/`
   - Demonstrasi GET: `http://localhost/pwd/2627o/ti1j/2611500073-PWD-TI1J-26270/pertemuan-09/indexGet.php`

## 5. Penerapan Larik

| Jenis              | Variabel pada `index.php`                             | Digunakan untuk                                                              |
| ------------------ | ----------------------------------------------------- | ---------------------------------------------------------------------------- |
| Larik asosiatif    | `$mahasiswa`                                          | Menyimpan data mahasiswa (nim, nama, prodi, semester, ipk, dan lain-lain)    |
| Larik asosiatif    | `$daftarProdi`, `$fokusProdi`, `$jenisPesanDiizinkan` | Mengganti ternary dan `switch` pada P6 dengan pencarian berdasarkan kunci    |
| Larik asosiatif    | `$profilSingkat`, `$ringkasanLarik`                   | Menampilkan pasangan label dan nilai dengan `foreach`                        |
| Larik indeks       | `$targetBelajar`, `$minatDiizinkan`                   | Menggantikan `for` dan `switch` pada target belajar; sumber pilihan checkbox |
| Larik multidimensi | `$teknologi`                                          | Tabel teknologi (nama dan peran)                                             |

Fungsi bawaan larik yang digunakan: `count()`, `implode()`, `sort()`, `range()`, `array_column()`, `array_filter()`, `array_key_exists()`, `in_array()`.

## 6. Penerapan Fungsi Buatan Sendiri

| Fungsi                                              | Tugas                                                      |
| --------------------------------------------------- | ---------------------------------------------------------- |
| `e($nilai)`                                         | Mengamankan keluaran HTML dengan `htmlspecialchars()`      |
| `bersihkan($nilai)`                                 | Normalisasi masukan (`trim()`), menolak nilai bukan skalar |
| `hitungSisaSemester($batas, $semester)`             | Menghitung sisa semester                                   |
| `tentukanKeteranganSemester($semester)`             | Menentukan semester awal, menengah, atau akhir             |
| `periksaRentangSemester($semester, $batas, $aktif)` | Menentukan status rentang semester                         |
| `ambilDataForm($sumber)`                            | Membaca dan menormalisasi data formulir menjadi larik      |
| `validasiFormulir(...)`                             | Memvalidasi data dan mengembalikan larik pesan kesalahan   |

Alur Post-Redirect-Get dari P7 tetap dipertahankan. Jika validasi gagal, pesan kesalahan disimpan di session lalu ditampilkan sebagai daftar dan dihapus setelah ditampilkan. Jika valid, data hasil formulir disimpan di session dan ditampilkan pada bagian "Data yang Diterima Peladen".

## 7. Perbaikan dari P7

| Masalah                                                                                                                                | Perbaikan                                                                            |
| -------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------ |
| Validasi JavaScript tidak menempel pada formulir karena atribut `data-validation="contact"` dan `data-form-feedback` tidak ada di HTML | Atribut ditambahkan pada formulir dan elemen pesan di `index.php` dan `indexGet.php` |
| Selector checkbox hanya mengenali `minat[]` sehingga formulir GET (`minat`) gagal divalidasi                                           | Selector mencakup `minat` dan `minat[]`                                              |

## 8. Hasil Pengujian

Isi kolom **Hasil** setelah kamu benar-benar menjalankan dan mengamatinya di peramban.

| No  | Pengujian                                                | Hasil yang diharapkan                                                                                             | Hasil |
| --- | -------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------- | ----- |
| 1   | Buka halaman utama melalui localhost                     | Halaman tampil tanpa galat PHP                                                                                    |       |
| 2   | Bagian Profil Singkat                                    | Nama, NIM, Program Studi, Fokus, Status, Semester, Sisa semester, IPK 3,75, Catatan "Belum ada" tampil dari larik |       |
| 3   | Target Belajar                                           | 5 butir, butir ke-5 "Menggunakan larik (array) dan fungsi PHP."                                                   |       |
| 4   | Tabel teknologi                                          | 6 baris (HTML, CSS, JavaScript, PHP, MySQL, Git/GitHub)                                                           |       |
| 5   | Ringkasan Fungsi Larik                                   | Jumlah target 5, jumlah teknologi 6, daftar tampil, daftar urut abjad tampil                                      |       |
| 6   | Kirim formulir kosong (validasi JavaScript)              | Pesan merah muncul, formulir tidak terkirim                                                                       |       |
| 7   | Nonaktifkan `script.js` sementara, kirim formulir kosong | Daftar pesan kesalahan dari PHP muncul                                                                            |       |
| 8   | Isi email `bukan-email`                                  | "Format email tidak valid."                                                                                       |       |
| 9   | Kirim data valid                                         | Pengalihan ke `index.php`, bagian "Data yang Diterima Peladen" tampil                                             |       |
| 10  | Muat ulang (Ctrl+Shift+R) setelah kirim                  | Tidak ada permintaan kirim ulang formulir                                                                         |       |
| 11  | Pesan `<b>Mahasiswa</b>`                                 | Tampil sebagai teks biasa                                                                                         |       |
| 12  | `indexGet.php` kirim data valid                          | Parameter tampil di URL dan di daftar "Parameter GET yang Diterima"                                               |       |
| 13  | `indexGet.php` kirim formulir kosong                     | Pesan validasi JavaScript muncul                                                                                  |       |

## 9. Galat dan Perbaikan

(Isi jika ada galat saat pengujian. Jika tidak ada, tulis: Tidak ditemukan kendala.)

## 10. Riwayat Git

| No  | Pesan commit                                                                   |
| --- | ------------------------------------------------------------------------------ |
| 1   | menyalin artefak pertemuan-07 ke pertemuan-09 untuk digunakan sebagai baseline |
| 2   | memperbaiki atribut dan selector validasi JavaScript                           |
| 3   | menerapkan larik dan fungsi PHP pada halaman profil                            |
| 4   | melengkapi README pertemuan-09                                                 |
