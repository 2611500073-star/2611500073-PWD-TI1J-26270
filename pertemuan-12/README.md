# Pertemuan 12 - CRUD CREATE: Penyimpanan Data dengan MySQLi Prepared Statement

Mata Kuliah : Pemrograman Web Dasar (IS205)
Mahasiswa : Selsen Aldiansyah (2611500073)
Repositori : https://github.com/2611500073-star/2611500073-PWD-TI1J-26270

## Ringkasan

Pada P12 aplikasi dikembangkan dari artefak P11 (operasi READ) menjadi aplikasi yang dapat menyimpan data
formulir Kontak ke tabel MySQL (operasi CREATE) menggunakan MySQLi Prepared Statement, dilengkapi validasi
sisi peladen, pola Post-Redirect-Get (PRG), flash message, dan old input berbasis session.

## Progres Pengerjaan

| Bagian | Materi                            | Status  |
| ------ | --------------------------------- | ------- |
| B.1    | Baseline P11 ke P12               | Selesai |
| B.2    | Direktori dan lingkungan          | Selesai |
| B.3    | Basis data dan tabel kontak       | Selesai |
| D.1    | Session                           | Selesai |
| D.2    | Pemeriksaan metode POST           | Selesai |
| D.3    | Pengambilan dan normalisasi data  | Selesai |
| D.4    | Validasi sisi peladen             | Selesai |
| D.5    | Pilihan checkbox                  | Selesai |
| D.6    | Uji validasi dan normalisasi      | Selesai |
| E      | INSERT dengan Prepared Statement  | Selesai |
| F      | PRG, flash message, old input     | Selesai |
| G      | Ekspor basis data dan pengumpulan | Selesai |

---

## B. Persiapan

- Artefak `pertemuan-11` disalin ke `pertemuan-12` sebagai baseline, `pertemuan-11` tidak diubah.
- Lingkungan: Laragon (Apache dan MySQL berjalan).
- Alamat aplikasi: `http://localhost/pwd/2627o/ti1j/2611500073-PWD-TI1J-26270/pertemuan-12/index.php`
- Basis data: `db_pwd_2611500073`
- Tabel: `tbl_kontak_2611500073` (9 atribut: id, nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan;
  `id` primary key dengan AUTO_INCREMENT).

## D. Pemrosesan dan Validasi Data Formulir

- `session_start()` ditulis di bagian awal `index.php`, sebelum `require_once` dan keluaran HTML.
- Pemrosesan hanya berjalan ketika `$_SERVER["REQUEST_METHOD"] === "POST"`.
- Data teks diambil dari `$_POST` dengan `?? null`, `is_string()`, dan `trim()`.
- Validasi sisi peladen:

| No  | Data        | Aturan                              |
| --- | ----------- | ----------------------------------- |
| 1   | nama        | 3 sampai 50 karakter                |
| 2   | email       | format valid (`filter_var`)         |
| 3   | semester    | bilangan bulat 1 sampai 14          |
| 4   | tanggal     | format YYYY-MM-DD dan `checkdate()` |
| 5   | jenis pesan | `pertanyaan` atau `saran`           |
| 6   | prodi       | `SI` atau `TI`                      |
| 7   | pesan       | wajib diisi, maksimal 300 karakter  |

- Checkbox `minat[]` diperiksa dengan `is_array()`, `foreach`, dan `in_array()` (hanya `HTML` atau `CSS`),
  lalu digabung dengan `implode(", ", ...)`. Minimal satu topik harus dipilih.
- Pengujian: `data-validation` diubah sementara menjadi `nonaktif` agar data sampai ke PHP, lalu dikembalikan
  ke `contact`. Data valid menghasilkan `$errors` kosong, data tidak valid menghasilkan pesan sesuai aturan
  yang dilanggar. Hasil pengujian sesuai yang diharapkan.

## E. Penyimpanan Data dengan MySQLi Prepared Statement

- Kueri: `INSERT INTO tbl_kontak_2622500051 (nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan)
VALUES (?, ?, ?, ?, ?, ?, ?, ?)` (8 kolom, 8 placeholder; `id` tidak disertakan karena AUTO_INCREMENT).
- Urutan fungsi: `mysqli_prepare()`, `mysqli_stmt_bind_param()` dengan tipe `"ssisssss"`
  (semester bertipe integer), `mysqli_stmt_execute()`, lalu `mysqli_stmt_close()`.
- Pengujian data valid: record baru tersimpan dan tampil pada tab Browse phpMyAdmin serta pada bagian
  "Data Kontak dari Basis Data" di halaman (contoh: ID 6 dan ID 7).
- Penanganan kegagalan INSERT: diperiksa pada kode (blok `else` pada `mysqli_prepare()` dan
  `mysqli_stmt_execute()`). Kegagalan tidak dipaksakan dengan mengubah struktur tabel.

## F. PRG, Flash Message, dan Old Input

1. **PRG**: setelah pemrosesan POST, `header("Location: index.php#contact"); exit;` mengalihkan ke halaman GET.
2. **Flash message**: `$_SESSION["status_validasi"]` dan `$_SESSION["form_errors"]` diambil setelah redirect,
   ditampilkan pada bagian Kontak, lalu dihapus dengan `unset()` agar hanya tampil sekali.
3. **Old input**: `$_SESSION["old_input"]` mengisi kembali formulir ketika validasi atau penyimpanan gagal.
   Nilai ditampilkan dengan `htmlspecialchars()`; radio, checkbox, select, dan textarea dipulihkan dengan
   pemeriksaan nilai.
4. **Pengamanan keluaran**: pesan ditampilkan melalui `bersihkan()` (`htmlspecialchars`).
5. **CSS**: kelas `.form-feedback-success` dan `.form-feedback-error` ditambahkan pada `style.css`.

Hasil pengujian:

- Data valid: pesan keberhasilan "Data berhasil disimpan ke database." tampil pada bagian Kontak dan record baru tersimpan di tabel.
- Muat ulang halaman (F5) setelah pengiriman: tidak ada pengiriman ulang data POST, sehingga data tidak tersimpan ganda (PRG berfungsi).
- Data tidak valid (`data-validation` diubah sementara menjadi `nonaktif`): peramban kembali ke formulir, pesan kesalahan tampil, dan nilai yang telah diisi tetap terisi kembali (old input).
- Atribut `data-validation` sudah dikembalikan ke `contact`, dan seluruh `var_dump` pengujian sudah dinonaktifkan.

## G. Berkas yang Dikumpulkan

- `index.php`, `koneksi.php`, `fungsi.php`, `script.js`, `style.css`, `README.md`
- `db_pwd_2622500051.sql` (ekspor struktur tabel dan data terbaru)

## Riwayat Commit Utama

- menyalin artefak pertemuan-11 ke pertemuan-12 sebagai baseline
- menyiapkan direktori dan lingkungan pengembangan pertemuan-12
- memeriksa kesiapan basis data dan tabel kontak P12
- mengaktifkan session pada halaman utama P12
- menambahkan pemeriksaan metode POST pada P12
- mengambil dan menormalisasi data formulir P12
- menerapkan validasi sisi peladen pada formulir P12
- mengolah dan memvalidasi pilihan checkbox P12
- menguji validasi dan normalisasi data formulir P12
- menguji penyimpanan data dan penanganan INSERT P12
- Menerapkan PRG flash message dan old input P12
- memperbarui README dan ekspor basis data P12
