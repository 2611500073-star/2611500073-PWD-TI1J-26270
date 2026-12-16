# Pertemuan 13 - CRUD UPDATE I: Pemilihan Data dan Formulir Edit

Mata Kuliah: Pemrograman Web Dasar (IS205)
NIM: 2611500073

Dokumentasi pengembangan P13 menggunakan artefak P12 sebagai baseline. Pembahasan P13 dibatasi pada pemilihan satu record berdasarkan primary key dan penyajian data lama pada formulir edit. Penyimpanan perubahan (UPDATE) tidak termasuk dalam P13.

## B.1 Pemeriksaan Artefak Baseline P12

- Direktori sumber: `pertemuan-12/`
- Status aplikasi: Dapat dijalankan
- Tampilan profil dan navigasi: Berfungsi
- Formulir Kontak: Dapat ditampilkan
- Fitur READ: Data kontak berhasil ditampilkan
- Fitur CREATE: Data kontak baru berhasil disimpan

Catatan hasil pemeriksaan:
Aplikasi P12 dapat dijalankan melalui localhost. Data kontak dari tabel `tbl_kontak_2611500073` berhasil ditampilkan. Formulir tambah juga dapat digunakan untuk menyimpan data kontak baru.

Status pemeriksaan: Berhasil
Catatan kendala: Tidak ada

**Hasil pemeriksaan struktur direktori:**

- `index.php`: Sesuai
- `fungsi.php`: Tersedia
- `koneksi.php`: Tersedia
- `script.js`: Tersedia
- `style.css`: Tersedia
- `README.md`: Tersedia
- `db_pwd_2611500073.sql`: Tersedia
- Direktori `img/` dan berkas `foto-profil.jpg`: Tersedia

**Hasil pemeriksaan layanan:**

- Apache: Berjalan
- MySQL: Berjalan

**Alamat aplikasi P13:**
`http://localhost/pwd/2627o/ti1j/2611500073-PWD-TI1J-26270/pertemuan-13/index.php`

**Hasil pengujian aplikasi:**

- Halaman utama: Dapat diakses
- Tampilan profil dan navigasi: Sesuai
- Formulir Kontak: Dapat ditampilkan
- Penyajian data kontak: Data berhasil ditampilkan

**Catatan hasil pemeriksaan:**
Aplikasi P13 dapat diakses melalui localhost dan data kontak dapat ditampilkan.

**Status pemeriksaan:** Berhasil

**Catatan kendala:**
Tidak ada

## B.3 Pemeriksaan Basis Data dan Tabel Kontak

- Nama basis data: db_pwd_2611500073
- Nama tabel: tbl_kontak_2611500073
- Atribut primary key: id
- Tipe data id: INT
- AUTO_INCREMENT: Ya
- Jumlah record saat pemeriksaan: 7
- Record yang tersedia untuk pengujian: ID 1 sampai 7

Hasil pemeriksaan:

- Basis data tersedia: Ya
- Tabel kontak tersedia: Ya
- Primary key dan AUTO_INCREMENT sesuai: Ya
- Record kontak tersedia: Ya

Catatan: Pemeriksaan struktur dilakukan melalui tab Structure di phpMyAdmin. Jumlah record bertambah menjadi 9 (ID 9) setelah pengujian pada tahap berikutnya.

## D.3 Pengujian Tautan Edit dan Pengiriman Primary Key

**Hasil pemeriksaan tautan Edit:**

| ID Record | Tautan Edit | Parameter ID pada URL | Hasil  |
| --------- | ----------- | --------------------- | ------ |
| 1         | Dipilih     | `id=1`                | Sesuai |
| 8         | Dipilih     | `id=8`                | Sesuai |

**Contoh URL yang dihasilkan:**

- Record ID 1: `index.php?id=1#contact`
- Record ID 8: `index.php?id=8#contact`

**Catatan hasil pengujian:**
Setiap record memiliki tautan Edit. Parameter id pada URL sesuai dengan primary key record yang dipilih, dan tampilan diarahkan ke bagian formulir Kontak melalui `#contact`.

**Status pengujian:** Berhasil

**Catatan kendala:**
Tidak ada

## E.4 Pengujian Penerimaan dan Validasi Primary Key melalui GET

**Hasil pengujian:**

| Parameter ID | Kondisi yang Diuji       | Hasil Aktual   |
| ------------ | ------------------------ | -------------- |
| `1`          | Bilangan bulat positif   | Lolos validasi |
| `abc`        | Bukan bilangan bulat     | Ditolak        |
| `0`          | Di bawah batas minimal 1 | Ditolak        |

**Contoh URL yang diuji:**

- ID valid: `index.php?id=1#contact`
- ID tidak valid: `index.php?id=abc#contact`
- ID tidak valid: `index.php?id=0#contact`

**Catatan hasil pengujian:**
ID valid tidak menghasilkan pesan kesalahan validasi. Nilai `abc` dan `0` menghasilkan pesan `ID data tidak valid.`.

**Status pengujian:** Berhasil

**Catatan kendala:**
Tidak ada

## F.7 Pengujian Pengambilan Satu Record Menggunakan MySQLi Prepared Statement

### 1. Kueri SELECT

Kueri yang digunakan untuk mengambil satu record berdasarkan primary key:

```sql
SELECT * FROM tbl_kontak_2611500073 WHERE id = ?
```

### 2. Penggunaan MySQLi Prepared Statement

- `mysqli_prepare()`: menyiapkan statement SELECT.
- `mysqli_stmt_bind_param()`: mengikat parameter ID menggunakan tipe `i` (integer).
- `mysqli_stmt_execute()`: menjalankan statement.
- `mysqli_stmt_get_result()`: mengambil hasil kueri.
- `mysqli_fetch_assoc()`: mengambil satu record dalam bentuk larik asosiatif.
- `mysqli_free_result()`: melepaskan hasil kueri.
- `mysqli_stmt_close()`: menutup statement.

### 3. Penanganan Kondisi

| Kondisi                   | Pesan aplikasi                           |
| ------------------------- | ---------------------------------------- |
| Persiapan statement gagal | Kueri pengambilan data gagal disiapkan.  |
| Eksekusi kueri gagal      | Kueri pengambilan data gagal dijalankan. |
| Hasil kueri gagal dibaca  | Hasil pengambilan data gagal dibaca.     |
| Record tidak ditemukan    | Data dengan ID tersebut tidak ditemukan. |
| Record ditemukan          | Data berhasil ditemukan.                 |

### 4. Hasil Pengujian

| ID yang Diuji | Kondisi Record        | Pesan Aktual                             | Hasil  |
| ------------- | --------------------- | ---------------------------------------- | ------ |
| 1             | Record tersedia       | Data berhasil ditemukan.                 | Sesuai |
| 122           | Record tidak tersedia | Data dengan ID tersebut tidak ditemukan. | Sesuai |

### 5. Catatan Hasil Pengujian

Aplikasi berhasil mengambil record berdasarkan ID dan menampilkan pesan yang sesuai ketika record tidak ditemukan.

**Status pengujian:** Berhasil

**Catatan kendala:**
Tidak ada

## G.1 Penentuan Sumber Nilai Formulir

**Variabel yang digunakan:**

| Variabel           | Fungsi                                                     |
| ------------------ | ---------------------------------------------------------- |
| `$modeEdit`        | Menentukan apakah URL memuat parameter `id`                |
| `$recordDitemukan` | Menentukan apakah record berhasil diperoleh melalui SELECT |
| `$nilaiForm`       | Menentukan sumber nilai awal formulir                      |
| `$oldInput`        | Mempertahankan masukan sebelumnya pada formulir tambah     |

**Hasil pemeriksaan kode:**

- Kode pengambilan `$oldInput` dari session: Tetap tersedia
- Deklarasi `$modeEdit`: Sesuai
- Deklarasi `$recordDitemukan`: Sesuai
- Penentuan `$nilaiForm`: Sesuai

**Catatan hasil pemeriksaan:**
Sumber nilai formulir dibedakan antara data record hasil SELECT (`$dataEdit`) dan old input dari proses CREATE (`$oldInput`). Kode pengambilan `$oldInput` dari session pada P12 tetap dipertahankan.

**Status pemeriksaan:** Sesuai

**Catatan kendala:**
Tidak ada

## G.2 Pengolahan Data Minat untuk Checkbox

**Kode pengolahan:**

```php
$minatForm = $recordDitemukan
    ? array_map("trim", explode(",", $dataEdit["minat"]))
    : ($oldInput["minat"] ?? []);
```

**Hasil pemeriksaan kode:**

- Sumber data mode edit: `$dataEdit["minat"]`
- Pemisah data: koma (`,`)
- Fungsi pemisah teks: `explode()`
- Fungsi penghapus spasi: `array_map("trim", ...)`
- Sumber data mode tambah: `$oldInput["minat"]`

**Contoh perubahan data:**

Data teks: `HTML, CSS`
Hasil larik: `["HTML", "CSS"]`

**Catatan hasil pemeriksaan:**
Deklarasi `$minatForm` berada setelah deklarasi `$nilaiForm`. Data minat dari basis data berhasil diubah menjadi larik sehingga dapat diperiksa menggunakan `in_array()`.

**Status pemeriksaan:** Sesuai

**Catatan kendala:**
Tidak ada

## G.3 Penerapan Nilai Awal pada Input dan Textarea

**Elemen formulir yang diperbarui:**

| Elemen   | Sumber nilai             | Pengamanan keluaran |
| -------- | ------------------------ | ------------------- |
| Nama     | `$nilaiForm["nama"]`     | `bersihkan()`       |
| Email    | `$nilaiForm["email"]`    | `bersihkan()`       |
| Semester | `$nilaiForm["semester"]` | `bersihkan()`       |
| Tanggal  | `$nilaiForm["tanggal"]`  | `bersihkan()`       |
| Pesan    | `$nilaiForm["pesan"]`    | `bersihkan()`       |

**Hasil pemeriksaan kode:**

- Input nama: Sesuai
- Input email: Sesuai
- Input semester: Sesuai
- Input tanggal: Sesuai
- Textarea pesan: Sesuai

**Catatan hasil pemeriksaan:**
Kelima elemen menggunakan `$nilaiForm` dan tetap memakai `bersihkan()` sebelum nilai ditampilkan ke HTML. Nilai textarea ditampilkan di antara tag pembuka dan penutup.

**Status pemeriksaan:** Sesuai

**Catatan kendala:**
Tidak ada

## G.4 Pengujian Prefill Radio, Checkbox, dan Select

**Data pilihan pada record yang diuji:**

- ID record: 9
- Jenis pesan: Pertanyaan
- Minat: HTML, CSS
- Program studi: Sistem Informasi

**Hasil pemeriksaan formulir edit:**

| Elemen               | Data pada record | Hasil tampilan |
| -------------------- | ---------------- | -------------- |
| Radio jenis pesan    | pertanyaan       | Sesuai         |
| Checkbox HTML        | Dipilih          | Sesuai         |
| Checkbox CSS         | Dipilih          | Sesuai         |
| Select program studi | SI               | Sesuai         |

**Pemeriksaan formulir tambah:**

- Radio jenis pesan: Sesuai
- Checkbox minat: Sesuai
- Select program studi: Sesuai

**Catatan hasil pengujian:**
Pilihan yang ditampilkan pada formulir edit sesuai dengan data record. Mekanisme old input pada formulir tambah tetap berfungsi.

**Status pengujian:** Berhasil

**Catatan kendala:**
Tidak ada

## G.5 Pengujian Mode Formulir Tambah dan Edit

### 1. Mode Tambah

- Tombol Kirim: Ditampilkan
- Tombol Batal: Ditampilkan
- Validasi JavaScript: Berfungsi

### 2. Mode Edit

- Data awal formulir: Sesuai
- Tombol Kirim: Tidak ditampilkan
- Tombol Batal: Tidak ditampilkan
- Keterangan penyimpanan perubahan P14: Ditampilkan
- Pengiriman formulir edit: Dicegah

**Catatan hasil pengujian:**
Formulir tambah tetap berfungsi seperti pada P12, sedangkan formulir edit hanya digunakan untuk menampilkan data awal.

**Batas implementasi P13:**
Formulir edit belum memiliki mekanisme penyimpanan perubahan. Operasi UPDATE akan dikembangkan pada P14.

**Status pengujian:** Berhasil

**Catatan kendala:**
Tidak ada

## Ekspor Basis Data

Basis data `db_pwd_2611500073` diekspor ke berkas `db_pwd_2611500073.sql` yang memuat struktur tabel dan data terbaru hasil praktikum P13.
