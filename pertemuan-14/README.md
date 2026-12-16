# PWD - Pertemuan 14 (UPDATE II)

## Identitas Pengembangan

- Mata kuliah: Pemrograman Web Dasar
- NIM: 2611500073
- Pertemuan: 14
- Topik: CRUD UPDATE II: Validasi dan Penyimpanan Perubahan Data
- Direktori pengembangan: `pertemuan-14/`
- Baseline: Kode final P13

## Ruang Lingkup P14

P14 melanjutkan P13 dengan menyimpan perubahan data ke tabel `tbl_kontak_2611500073`.

1. Memproses formulir edit dengan metode POST.
2. Memvalidasi primary key dan data masukan di server.
3. Menormalisasi masukan sebelum disimpan.
4. Menyimpan perubahan dengan MySQLi Prepared Statement.
5. Menerapkan PRG dan flash message berbasis session.
6. Mempertahankan nilai masukan saat proses gagal.
7. Menguji UPDATE dan memverifikasi hasilnya lewat READ.
8. Mendokumentasikan pekerjaan dengan Git/GitHub.

CREATE dan READ tetap dipertahankan. DELETE tidak dibahas di P14.

## Catatan Tahapan Pengembangan

**Tahap A - Pendahuluan**

- Posisi P14: lanjutan pemilihan data dan formulir edit dari P13.
- Fokus: validasi dan penyimpanan perubahan data.
- Status: ruang lingkup sudah dipahami.
- Perubahan kode: belum ada.

## B.1 Pemeriksaan Artefak P13

- Direktori sumber: `pertemuan-13/`
- Status aplikasi: Dapat dijalankan
- Tampilan profil dan navigasi: Berfungsi
- Fitur READ: Data berhasil ditampilkan
- Formulir edit: Data record berhasil ditampilkan
- Fitur CREATE: Berhasil

**Catatan hasil pemeriksaan:**
Aplikasi P13 dapat dijalankan melalui localhost. Daftar data kontak tampil, formulir edit terisi sesuai data yang dipilih, dan formulir tambah dapat menyimpan data baru.

**Status pemeriksaan:** Berhasil

**Catatan kendala:**
Tidak ada

## B.2 Pemeriksaan Struktur Direktori dan Lingkungan Pengembangan

**Hasil pemeriksaan struktur direktori:**

- `index.php`: Tersedia
- `fungsi.php`: Tersedia
- `koneksi.php`: Tersedia
- `script.js`: Tersedia
- `style.css`: Tersedia
- `README.md`: Tersedia
- `db_pwd_2622500051.sql`: Tersedia
- Direktori `img/` dan berkas `foto-profil.jpg`: Tersedia

**Hasil pemeriksaan layanan:**

- Apache: Berjalan
- MySQL: Berjalan

**Alamat aplikasi P14:**
`http://localhost/pwd/2627o/ti1j/2611500073-PWD-TI1J-26270/pertemuan-14/index.php`

**Hasil pengujian aplikasi:**

- Halaman utama: Dapat diakses
- Tampilan profil dan navigasi: Sesuai
- Penyajian data kontak: Data berhasil ditampilkan

**Catatan hasil pemeriksaan:**
Struktur direktori P14 lengkap dan aplikasi dapat diakses melalui localhost.

**Status pemeriksaan:** Berhasil

**Catatan kendala:**
Tidak ada

## B.3 Pemeriksaan Basis Data dan Tabel Kontak

- Nama basis data: `db_pwd_2611500073`
- Nama tabel: `tbl_kontak_2611500073`
- Atribut primary key: `id`
- Tipe data `id`: `INT`
- `AUTO_INCREMENT`: Ya
- Jumlah record saat pemeriksaan: 8
- Record yang tersedia untuk pengujian: ID 1-8

**Hasil pemeriksaan:**

- Basis data tersedia: Ya
- Tabel kontak tersedia: Ya
- Struktur atribut sesuai: Ya
- Primary key dan `AUTO_INCREMENT` sesuai: Ya
- Record kontak tersedia: Ya

**Catatan hasil pemeriksaan:**
Basis data dan tabel tersedia, struktur tabel sesuai, dan data kontak bisa dipakai untuk pengujian.

**Status pemeriksaan:** Berhasil

**Catatan kendala:**
Tidak ada

## C. Pemahaman Alur Validasi dan Penyimpanan Perubahan Data

Materi yang dipelajari: alur UPDATE, pengiriman POST, pemeriksaan aksi, validasi primary key dan data masukan, prepared statement, PRG dan flash message, session, serta verifikasi melalui READ.

**Hasil pemahaman:**
Data dari formulir edit dikirim dengan POST, diperiksa dan divalidasi di server, lalu disimpan dengan UPDATE berdasarkan ID. Setelah itu halaman dialihkan dan hasilnya dicek pada daftar kontak. Jika gagal, isian pengguna dipertahankan.

**Status pembelajaran:** Selesai

**Perubahan kode:** Belum ada.

## D.1 Pemeriksaan Struktur Formulir Edit

- Berkas yang diperiksa: `index.php`
- Elemen formulir: `#contactForm`
- Metode formulir: `POST`
- Tujuan pengiriman: `index.php`
- Pencegahan pengiriman pada mode edit: Ditemukan
- Data lama pada formulir edit: Ditampilkan
- Tombol formulir tambah: Tersedia

**Hasil pemeriksaan aktual:**
Mode edit menampilkan data lama dan pengiriman masih dicegah. Mode tambah memiliki tombol Kirim dan Batal.

**Status pemeriksaan:** Selesai

## D.2 Mengaktifkan Pengiriman Formulir Edit

- Berkas: `index.php`
- Lokasi perubahan: Elemen pembuka `#contactForm`
- Metode pengiriman: `POST`
- Atribut `onsubmit="return false;"`: Sudah dihapus

**Hasil pemeriksaan aktual:**
Atribut pencegah pengiriman sudah dihapus dan halaman tetap tampil normal.

**Status:** Selesai

**Catatan:** Informasi aksi dan primary key ditambahkan pada tahap berikutnya.

## D.3 Menambahkan Aksi Formulir dan Primary Key

- Berkas: `index.php`
- Lokasi penambahan: Setelah pembuka `<form>`, sebelum `form-feedback`
- Input tersembunyi `aksi`: Sudah ditambahkan
- Input tersembunyi `id` pada mode edit: Sudah ditambahkan
- Formulir edit: `aksi` = update, `id` = sesuai record yang dipilih
- Formulir tambah: `aksi` = tambah

**Status:** Selesai

**Catatan kendala:** Tidak ada

## D.4 Pemisahan Tombol Formulir Tambah dan Edit

- Formulir tambah: tombol Kirim dan Batal ditampilkan
- Formulir edit: tombol Simpan Perubahan dan tautan Batal ditampilkan
- Tujuan tautan Batal: Sesuai (`index.php#contact`)
- Record tidak ditemukan: tombol pengiriman tidak ditampilkan

**Status:** Selesai

**Catatan kendala:** Tidak ada

## E.1 Pemeriksaan Metode Permintaan

- Berkas: `index.php`
- Pemeriksaan: `$_SERVER["REQUEST_METHOD"] === "POST"`
- Kondisi pemeriksaan: Tetap tersedia
- Posisi pemeriksaan: Sebelum pemrosesan data formulir

**Status:** Selesai

**Catatan kendala:** Tidak ada

## E.2 Pemeriksaan Aksi Formulir

- Variabel aksi: `$aksiForm`
- Nilai yang diizinkan: `tambah` dan `update`
- Pemeriksaan menggunakan: `in_array()`
- Penanganan aksi tidak valid: session, redirect, dan `exit`
- Nilai aksi sesuai dengan input tersembunyi pada formulir

**Status:** Selesai

**Catatan kendala:** Tidak ada

## E.3 Validasi Primary Key

- Variabel masukan: `$idInput`
- Variabel hasil validasi: `$idUpdate`
- Sumber nilai: `$_POST["id"]`
- Fungsi validasi: `FILTER_VALIDATE_INT` dengan batas minimum 1
- Validasi hanya dijalankan untuk aksi `update`
- Penanganan ID tidak valid: session, redirect, dan `exit`

**Status:** Selesai

**Catatan kendala:** Tidak ada

## E.4 Pemeriksaan Penanganan Permintaan Tidak Valid

- Aksi formulir tidak valid: Ditangani
- Primary key tidak valid: Ditangani
- Pesan kesalahan disimpan melalui session: Ya
- Redirect dilakukan: Ya
- Pemrosesan dihentikan menggunakan `exit`: Ya
- Urutan pemeriksaan: Sesuai (diperiksa dari kode, pengujian langsung dilakukan setelah alur UPDATE selesai)

**Status:** Selesai

**Catatan kendala:** Tidak ada

## F.1 Pengambilan Data Masukan Formulir

- Sumber data: `$_POST`
- Data teks: nama, email, semester, tanggal, jenis pesan, program studi, dan pesan
- Data checkbox: `minat`
- Pemeriksaan tipe data: `is_string()` dan `is_array()`
- Pilihan checkbox dibatasi pada `HTML` dan `CSS`

**Status:** Selesai

**Catatan kendala:** Tidak ada

## F.2 Normalisasi Data Masukan

- Normalisasi teks: `trim()`
- Pembatasan checkbox: `in_array()`
- Penghapusan duplikasi: `array_unique()`
- Penyusunan ulang indeks: `array_values()`

**Status:** Selesai

**Catatan kendala:** Tidak ada

## F.3 Validasi Data Masukan

Aturan validasi dari baseline sudah sama dengan ketentuan P14, sehingga dipertahankan.

- Nama, email, semester, tanggal: Sesuai
- Jenis pesan, minat, program studi, pesan: Sesuai

**Status:** Selesai

**Catatan kendala:** Tidak ada

## F.4 Penyusunan Nilai Masukan

- Nama larik: `$oldInput`
- Jumlah elemen: 8 (nama, email, semester, tanggal, jenis pesan, minat, program studi, pesan)

**Status:** Selesai

**Catatan kendala:** Tidak ada

## F.5 Penanganan Kesalahan Validasi

- Pemeriksaan kesalahan: `count($errors) > 0`
- Pesan kesalahan: `$_SESSION["form_errors"]`
- Nilai masukan: `$_SESSION["old_input"]`
- Pesan keberhasilan sebelumnya dihapus dengan `unset()`
- Cabang UPDATE (`elseif`) dipisahkan dari CREATE (`else`); isi UPDATE dibuat pada Tahap G

**Status:** Selesai

**Catatan kendala:** Tidak ada

## G.1 Pemeriksaan Keberadaan Record

- Variabel kueri: `$sqlCek`
- Tabel: `tbl_kontak_2622500051`
- Kondisi pencarian: `WHERE id = ?`
- Parameter: `$idUpdate` dengan tipe `i`
- Variabel hasil pemeriksaan: `$recordAda`

**Status:** Selesai

**Catatan kendala:** Tidak ada

## G.2 Penyusunan Kueri UPDATE

- Variabel kueri: `$sqlUpdate`
- Jumlah atribut yang diperbarui: 8
- Kondisi record: `WHERE id = ?`
- Penggabungan pilihan minat: `implode(", ", $minatValid)`

**Status:** Selesai

**Catatan kendala:** Tidak ada

## G.3 Persiapan Kueri UPDATE

- Fungsi: `mysqli_prepare()`
- Koneksi: `$koneksi`
- Variabel statement: `$stmtUpdate`

**Status:** Selesai

**Catatan kendala:** Tidak ada

## G.4 Pengikatan Parameter UPDATE

- Fungsi: `mysqli_stmt_bind_param()`
- String tipe: `ssisssssi`
- Jumlah parameter: 9, dengan primary key `$idUpdate`

**Status:** Selesai

**Catatan kendala:** Tidak ada

## G.5 Eksekusi Kueri UPDATE

- Fungsi eksekusi: `mysqli_stmt_execute()`
- Pesan keberhasilan: `$_SESSION["status_validasi"]`
- Pesan kegagalan: `$_SESSION["form_errors"]`
- Nilai masukan dipertahankan: `$_SESSION["old_input"]`
- Penutupan statement: `mysqli_stmt_close()`

**Status:** Selesai

**Catatan kendala:** Tidak ada

## G.6 Penanganan Hasil dan Kegagalan UPDATE

- Record tidak ditemukan: Ditangani
- Kueri UPDATE gagal disiapkan: Ditangani
- Eksekusi UPDATE gagal dan berhasil: Ditangani
- Nilai masukan disimpan ketika gagal: Ya
- Statement ditutup: Ya
- Kode CREATE tetap dipertahankan: Ya

**Status:** Selesai

**Catatan kendala:** Tidak ada

## H.1 Memahami Pola PRG

- Metode pengiriman formulir: POST
- Metode setelah redirect: GET
- Redirect dengan `header()`, lalu dihentikan dengan `exit`
- Pesan sementara disimpan dalam session

**Status:** Selesai

**Catatan kendala:** Tidak ada

## H.2 Penentuan Tujuan Redirect

- Variabel pemeriksaan: `$updateGagal`
- UPDATE gagal: `index.php?id={id}#contact`
- UPDATE berhasil atau CREATE: `index.php#contact`

**Status:** Selesai

**Catatan kendala:** Tidak ada

## H.3 Pemertahanan Konteks Edit

- Kondisi kegagalan UPDATE: Sesuai
- Primary key disertakan pada tujuan redirect saat gagal: Ya

**Status:** Selesai

**Catatan kendala:** Tidak ada

## H.4 Penampilan Flash Message

- Pesan kesalahan (`$errors`, `form-feedback-error`): Tersedia
- Pesan keberhasilan (`$statusValidasi`, `form-feedback-success`): Tersedia
- Posisi pesan: Sebelum formulir
- Keluaran diamankan dengan `bersihkan()`

**Status:** Selesai

**Catatan kendala:** Tidak ada

## H.5 Pengelolaan Flash Message dan Session

- Pengambilan `form_errors`, `status_validasi`, `old_input`: Sesuai
- Pemeriksaan `$hasOldInput`: Sesuai
- Pengambilan `blokir_form`: Sesuai
- Penghapusan session setelah diambil: Sesuai

**Status:** Selesai

**Catatan kendala:** Tidak ada

## I.1 Penyimpanan Nilai Masukan ke Session

`$oldInput` disimpan ke session pada kondisi:

- Validasi gagal: Tersedia
- Record tidak ditemukan: Tersedia
- Kueri UPDATE gagal disiapkan: Tersedia
- Eksekusi UPDATE gagal: Tersedia

**Status:** Selesai

**Catatan kendala:** Tidak ada

## I.2 Pengambilan Nilai Masukan dari Session

- Pengambilan `$oldInput`: Sesuai
- Deklarasi `$hasOldInput`: Sesuai
- Penghapusan `$_SESSION["old_input"]`: Sesuai
- Urutan penempatan kode: Sesuai

**Status:** Selesai

**Catatan kendala:** Tidak ada

## I.3 Penentuan Sumber Nilai Formulir

- `$nilaiForm` memakai `$dataEdit` jika record ditemukan dan tidak ada old input: Sesuai
- `$nilaiForm` memakai `$oldInput` jika old input tersedia: Sesuai
- `$minatForm` memakai sumber nilai yang sama: Sesuai

**Status:** Selesai

**Catatan kendala:** Tidak ada

## I.4 Pengujian Pemertahanan Nilai Formulir

- ID record: (isi ID)
- Nama: (isi nama)

| Elemen formulir      | Hasil tampilan |
| -------------------- | -------------- |
| Nama                 | Sesuai         |
| Email                | Sesuai         |
| Semester             | Sesuai         |
| Tanggal              | Sesuai         |
| Radio jenis pesan    | Sesuai         |
| Checkbox minat       | Sesuai         |
| Select program studi | Sesuai         |
| Pesan                | Sesuai         |

Setelah validasi gagal (semester 0), isian yang dikirim ditampilkan kembali.

**Status pengujian:** Berhasil

**Catatan kendala:** Tidak ada

## I.5 Pengujian Primary Key dan Record Tidak Ditemukan

**Primary key tidak valid:**

- ID yang diuji: 0
- Pesan kesalahan: Ditampilkan
- Formulir: Tidak diblokir saat diakses lewat URL (tanpa tombol simpan)

**Record tidak ditemukan:**

- ID yang diuji: 999
- Pesan kesalahan: Ditampilkan
- Formulir edit: Ditampilkan
- Tombol Simpan Perubahan: Tidak ditampilkan

**Status pengujian:** Berhasil

**Catatan kendala:** Tidak ada

## J.1 Memastikan Pemisahan Aksi Formulir

- Formulir tambah: `aksi` = tambah, primary key tidak dikirim
- Formulir edit: `aksi` = update, primary key sesuai record yang dipilih
- Record tidak ditemukan: aksi UPDATE dan primary key tidak dikirim

**Status:** Selesai

**Catatan kendala:** Tidak ada

## J.2 Memastikan Formulir Edit Berdasarkan Record

- Record ditemukan: data awal, tombol Simpan Perubahan, dan tautan Batal ditampilkan
- Record tidak ditemukan: pesan ditampilkan dan tombol pengiriman tidak ditampilkan
- Mode tambah: tombol Kirim dan Batal ditampilkan

**Status:** Selesai

**Catatan kendala:** Tidak ada

## J.3 Menerapkan dan Menguji Kondisi Penampilan Formulir

- Kondisi penampilan: `if (!$blokirForm)`
- Kondisi normal: Formulir ditampilkan
- Pengujian sementara `$blokirForm = true`: Formulir disembunyikan
- Setelah perintah sementara dihapus: Formulir ditampilkan
- Perintah pengujian sementara: Sudah dihapus

**Status:** Selesai

**Catatan kendala:** Tidak ada

## J.4 Memverifikasi Hasil UPDATE melalui READ

- ID record: (isi ID)
- Nama sebelum UPDATE: (isi nama awal)
- Nama setelah UPDATE: (isi nama baru)
- Proses UPDATE: Berhasil
- Pesan keberhasilan: Ditampilkan
- Data terbaru pada READ: Ditampilkan
- Kesesuaian data: Sesuai

**Status:** Berhasil

**Catatan kendala:** Tidak ada
