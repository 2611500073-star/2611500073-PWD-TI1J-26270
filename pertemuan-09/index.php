<?php
session_start();

/* ==========================================================
   P9: Larik (array) dan fungsi PHP
   Melanjutkan P6 (dasar PHP) dan P7 (formulir, validasi, PRG)
   ========================================================== */

/* ---------- Konstanta ---------- */
const NAMA_MATA_KULIAH = "Pemrograman Web Dasar";
const BATAS_SEMESTER = 8;
const URL_GITHUB = "https://github.com/2611500073-star/2611500073-PWD-TI1J-26270";

/* ---------- Fungsi ---------- */

// Mengamankan keluaran HTML.
function e($nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

// Menormalisasi masukan: hanya nilai skalar yang diterima, spasi dihapus.
function bersihkan($nilai): string
{
    return is_scalar($nilai) ? trim((string) $nilai) : '';
}

// Menghitung jumlah karakter; memakai mbstring jika tersedia.
function panjangTeks(string $teks): int
{
    return function_exists('mb_strlen') ? mb_strlen($teks) : strlen($teks);
}

function hitungSisaSemester(int $batas, int $semester): int
{
    return $batas - $semester;
}

function tentukanKeteranganSemester(int $semester): string
{
    if ($semester < 3) {
        return "Semester awal";
    }
    if ($semester <= 6) {
        return "Semester menengah";
    }
    return "Semester akhir";
}

function periksaRentangSemester(int $semester, int $batas, bool $aktif): string
{
    $valid = $semester >= 1 && $semester <= $batas;
    return ($valid && $aktif) ? "Sesuai rentang" : "Perlu diperiksa";
}

// Membaca dan menormalisasi data formulir menjadi satu larik asosiatif.
function ambilDataForm(array $sumber): array
{
    return [
        'nama'        => bersihkan($sumber['nama'] ?? ''),
        'email'       => bersihkan($sumber['email'] ?? ''),
        'semester'    => bersihkan($sumber['semester'] ?? ''),
        'tanggal'     => bersihkan($sumber['tanggal'] ?? ''),
        'jenis_pesan' => bersihkan($sumber['jenis_pesan'] ?? ''),
        'prodi'       => bersihkan($sumber['prodi'] ?? ''),
        'pesan'       => bersihkan($sumber['pesan'] ?? ''),
        'minat'       => $sumber['minat'] ?? [],
    ];
}

// Memvalidasi data formulir di sisi peladen. Mengembalikan larik pesan kesalahan.
function validasiFormulir(
    array $data,
    array $jenisPesanDiizinkan,
    array $daftarProdi,
    array $minatDiizinkan
): array {
    $kesalahan = [];

    // Kelengkapan data.
    $wajibDiisi = [
        'nama'        => 'Nama lengkap wajib diisi.',
        'email'       => 'Email wajib diisi.',
        'semester'    => 'Semester wajib diisi.',
        'tanggal'     => 'Tanggal kunjungan wajib diisi.',
        'jenis_pesan' => 'Jenis pesan wajib dipilih.',
        'prodi'       => 'Program studi wajib dipilih.',
        'pesan'       => 'Pesan wajib diisi.',
    ];
    foreach ($wajibDiisi as $kolom => $pesanWajib) {
        if ($data[$kolom] === '') {
            $kesalahan[] = $pesanWajib;
        }
    }
    if (empty($data['minat'])) {
        $kesalahan[] = 'Minat wajib dipilih minimal satu.';
    }

    // Format dan rentang nilai.
    if ($data['nama'] !== '') {
        $panjangNama = panjangTeks($data['nama']);
        if ($panjangNama < 3 || $panjangNama > 50) {
            $kesalahan[] = 'Nama lengkap harus 3 sampai 50 karakter.';
        }
    }

    if ($data['email'] !== '' && filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
        $kesalahan[] = 'Format email tidak valid.';
    }

    if ($data['semester'] !== '') {
        $semester = filter_var($data['semester'], FILTER_VALIDATE_INT);
        if ($semester === false || $semester < 1 || $semester > 14) {
            $kesalahan[] = 'Semester harus berupa bilangan bulat antara 1 dan 14.';
        }
    }

    if ($data['tanggal'] !== '') {
        $tanggal = DateTime::createFromFormat('Y-m-d', $data['tanggal']);
        if ($tanggal === false || $tanggal->format('Y-m-d') !== $data['tanggal']) {
            $kesalahan[] = 'Format tanggal tidak valid.';
        }
    }

    if ($data['pesan'] !== '' && panjangTeks($data['pesan']) > 300) {
        $kesalahan[] = 'Pesan maksimal 300 karakter.';
    }

    // Kesesuaian dengan pilihan yang diizinkan.
    if ($data['jenis_pesan'] !== '' && !array_key_exists($data['jenis_pesan'], $jenisPesanDiizinkan)) {
        $kesalahan[] = 'Jenis pesan tidak valid.';
    }

    if ($data['prodi'] !== '' && !array_key_exists($data['prodi'], $daftarProdi)) {
        $kesalahan[] = 'Program studi tidak valid.';
    }

    if (!is_array($data['minat'])) {
        $kesalahan[] = 'Format pilihan topik tidak valid.';
    } else {
        foreach ($data['minat'] as $topik) {
            if (!in_array($topik, $minatDiizinkan, true)) {
                $kesalahan[] = 'Pilihan topik tidak valid.';
                break;
            }
        }
    }

    return $kesalahan;
}

/* ---------- Data (larik) ---------- */

// Larik asosiatif: data mahasiswa.
$mahasiswa = [
    'nim'            => "2611500073",
    'nama'           => "Selsen Aldiansyah",
    'prodi'          => "TI",
    'tahun_akademik' => "2026/2027",
    'semester'       => 1,
    'ipk'            => 3.75,
    'aktif'          => true,
    'catatan'        => null,
];

// Larik asosiatif: pilihan formulir dan keterangan program studi.
$daftarProdi = [
    'SI' => "Sistem Informasi",
    'TI' => "Teknik Informatika",
];

$fokusProdi = [
    'SI' => "Sistem informasi dan proses bisnis",
    'TI' => "Komputasi dan pengembangan perangkat lunak",
];

$jenisPesanDiizinkan = [
    'pertanyaan' => "Pertanyaan",
    'saran'      => "Saran",
];

// Larik indeks.
$minatDiizinkan = ['HTML', 'CSS'];

$targetBelajar = [
    "Memahami sintaks dasar PHP.",
    "Menggunakan variabel dan konstanta.",
    "Menerapkan operator dan percabangan.",
    "Menggunakan perulangan for dan while.",
    "Menggunakan larik (array) dan fungsi PHP.",
];

// Larik multidimensi: setiap elemen adalah larik asosiatif.
$teknologi = [
    ['nama' => "HTML",       'peran' => "Membentuk struktur halaman."],
    ['nama' => "CSS",        'peran' => "Mengatur tampilan halaman."],
    ['nama' => "JavaScript", 'peran' => "Menangani interaksi sisi klien."],
    ['nama' => "PHP",        'peran' => "Memproses data di sisi peladen."],
    ['nama' => "MySQL",      'peran' => "Menyimpan data pada basis data."],
    ['nama' => "Git/GitHub", 'peran' => "Mengelola versi kode."],
];

/* ---------- Pemrosesan formulir (Post-Redirect-Get) ---------- */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dataForm = ambilDataForm($_POST);
    $kesalahan = validasiFormulir($dataForm, $jenisPesanDiizinkan, $daftarProdi, $minatDiizinkan);

    if ($kesalahan === []) {
        $_SESSION['dataForm'] = $dataForm;
        unset($_SESSION['kesalahan']);
    } else {
        $_SESSION['kesalahan'] = $kesalahan;
        unset($_SESSION['dataForm']);
    }

    header('Location: index.php');
    exit;
}

// Permintaan GET: ambil pesan kesalahan (flash message) dan data hasil formulir.
$kesalahan = $_SESSION['kesalahan'] ?? [];
unset($_SESSION['kesalahan']);
$dataForm = $_SESSION['dataForm'] ?? null;

/* ---------- Nilai turunan untuk ditampilkan ---------- */

$semester = $mahasiswa['semester'];
$kodeProdi = $mahasiswa['prodi'];

$sisaSemester = hitungSisaSemester(BATAS_SEMESTER, $semester);
$keteranganSemester = tentukanKeteranganSemester($semester);
$statusSemester = periksaRentangSemester($semester, BATAS_SEMESTER, $mahasiswa['aktif']);
$namaProdi = $daftarProdi[$kodeProdi] ?? "Lainnya";
$fokusProgramStudi = $fokusProdi[$kodeProdi] ?? "Belum ditentukan";

// Larik asosiatif yang ditampilkan dengan foreach (label => nilai).
$profilSingkat = [
    'Nama'                         => $mahasiswa['nama'],
    'NIM'                          => $mahasiswa['nim'],
    'Program Studi'                => $namaProdi . " (" . $kodeProdi . ")",
    'Fokus program studi'          => $fokusProgramStudi,
    'Status mahasiswa'             => $mahasiswa['aktif'] ? "Aktif" : "Tidak aktif",
    'Semester'                     => $semester . " (" . $keteranganSemester . ")",
    'Sisa semester hingga batas'   => $sisaSemester,
    'Pemeriksaan rentang semester' => $statusSemester,
    'IPK'                          => number_format($mahasiswa['ipk'], 2, ',', '.'),
    'Catatan tambahan'             => $mahasiswa['catatan'] ?? "Belum ada",
];

// Fungsi larik: array_column, count, sort, implode.
$namaTeknologi = array_column($teknologi, 'nama');
$teknologiUrut = $namaTeknologi;
sort($teknologiUrut);

$ringkasanLarik = [
    'Jumlah target belajar'      => count($targetBelajar),
    'Jumlah teknologi'           => count($teknologi),
    'Daftar teknologi'           => implode(", ", $namaTeknologi),
    'Daftar teknologi (A sampai Z)' => implode(", ", $teknologiUrut),
];

// Label untuk bagian "Data yang Diterima Peladen".
$labelData = [
    'nama'        => "Nama",
    'email'       => "Email",
    'semester'    => "Semester",
    'tanggal'     => "Tanggal kunjungan",
    'jenis_pesan' => "Jenis pesan",
    'prodi'       => "Program studi",
];
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Profil Mahasiswa</title>
    <link rel="stylesheet" href="style.css" />
  </head>

  <body>
    <header>
      <div class="header-top">
        <h1>Profil Mahasiswa</h1>

        <button
          class="nav-toggle"
          id="navToggle"
          type="button"
          aria-label="Buka navigasi"
          aria-controls="navMenu"
          aria-expanded="false">
          &#9776;
        </button>
      </div>

      <nav aria-label="Navigasi utama">
        <ul id="navMenu">
          <li><a href="#home">Beranda</a></li>
          <li><a href="#about">Tentang</a></li>
          <li><a href="#contact">Kontak</a></li>
        </ul>
      </nav>
    </header>

    <main>
      <section id="home">
        <h2>Selamat Datang</h2>
        <p>
          Halo, saya <strong><?= e($mahasiswa['nama']) ?></strong>. Saya sedang
          mempelajari mata kuliah
          <strong><?= e(NAMA_MATA_KULIAH) ?></strong>
          pada tahun akademik <?= e($mahasiswa['tahun_akademik']) ?>.
        </p>

        <img
          src="img/selsen.jpg"
          alt="Foto profil <?= e($mahasiswa['nama']) ?>"
          width="150" />
      </section>

      <section id="about">
        <h2>Tentang Saya</h2>

        <article>
          <h3>Profil Singkat (Larik Asosiatif)</h3>
          <?php foreach ($profilSingkat as $label => $nilai): ?>
            <p><?= e($label) ?>: <?= e($nilai) ?></p>
          <?php endforeach; ?>

          <h3>Target Belajar (Larik Indeks)</h3>
          <ol>
            <?php foreach ($targetBelajar as $indeks => $target): ?>
              <li>Target belajar ke-<?= $indeks + 1 ?>: <?= e($target) ?></li>
            <?php endforeach; ?>
          </ol>

          <h3>Semester (Fungsi range)</h3>
          <ol>
            <?php foreach (range(1, 3) as $nomorSemester): ?>
              <li>Semester <?= $nomorSemester ?></li>
            <?php endforeach; ?>
          </ol>

          <h3>Program Studi Tersedia (Larik Asosiatif)</h3>
          <ul>
            <?php foreach ($daftarProdi as $kode => $nama): ?>
              <li><?= e($kode) ?>: <?= e($nama) ?></li>
            <?php endforeach; ?>
          </ul>

          <h3>Teknologi yang Dipelajari (Larik Multidimensi)</h3>
          <div class="tabel-bungkus">
            <table class="tabel-data">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Teknologi</th>
                  <th>Peran</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($teknologi as $indeks => $item): ?>
                  <tr>
                    <td><?= $indeks + 1 ?></td>
                    <td><?= e($item['nama']) ?></td>
                    <td><?= e($item['peran']) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

          <h3>Ringkasan Fungsi Larik</h3>
          <?php foreach ($ringkasanLarik as $label => $nilai): ?>
            <p><?= e($label) ?>: <?= e($nilai) ?></p>
          <?php endforeach; ?>
        </article>
      </section>

      <section id="contact">
        <h2>Kontak</h2>

        <?php if ($kesalahan !== []): ?>
          <ul class="form-feedback-error">
            <?php foreach ($kesalahan as $pesanKesalahan): ?>
              <li><?= e($pesanKesalahan) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <p>
          Kunjungi
          <a target="_blank" rel="noopener noreferrer" href="<?= e(URL_GITHUB) ?>">profil GitHub saya</a>.
        </p>

        <form
          id="contactForm"
          action="index.php"
          method="post"
          data-validation="contact"
          novalidate>
          <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input
              class="input-form"
              type="text"
              id="nama"
              name="nama"
              placeholder="Masukkan nama lengkap"
              minlength="3"
              maxlength="50"
              required />
          </div>

          <div class="form-group">
            <label for="email">Email</label>
            <input
              class="input-form"
              type="email"
              id="email"
              name="email"
              placeholder="nama@email.com"
              required />
          </div>

          <div class="form-group">
            <label for="semester">Semester</label>
            <input
              class="input-form"
              type="number"
              id="semester"
              name="semester"
              min="1"
              max="14"
              required />
          </div>

          <div class="form-group">
            <label for="tanggal">Tanggal Kunjungan</label>
            <input
              class="input-form"
              type="date"
              id="tanggal"
              name="tanggal"
              required />
          </div>

          <fieldset class="form-group">
            <legend>Jenis Pesan</legend>
            <?php foreach ($jenisPesanDiizinkan as $nilai => $label): ?>
              <input
                type="radio"
                id="<?= e($nilai) ?>"
                name="jenis_pesan"
                value="<?= e($nilai) ?>"
                required />
              <label for="<?= e($nilai) ?>"><?= e($label) ?></label>
            <?php endforeach; ?>
          </fieldset>

          <fieldset class="form-group">
            <legend>Topik yang Diminati</legend>
            <?php foreach ($minatDiizinkan as $topik): ?>
              <input
                type="checkbox"
                id="minat-<?= e(strtolower($topik)) ?>"
                name="minat[]"
                value="<?= e($topik) ?>" />
              <label for="minat-<?= e(strtolower($topik)) ?>"><?= e($topik) ?></label>
            <?php endforeach; ?>
          </fieldset>

          <div class="form-group">
            <label for="prodi">Program Studi</label>
            <select class="input-form" id="prodi" name="prodi" required>
              <option value="">-- Pilih Program Studi --</option>
              <?php foreach ($daftarProdi as $kode => $nama): ?>
                <option value="<?= e($kode) ?>"><?= e($nama) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label for="pesan">Pesan</label>
            <textarea
              class="input-form"
              id="pesan"
              name="pesan"
              maxlength="300"
              placeholder="Tulis pesan Anda"
              required></textarea>
          </div>

          <p id="formFeedback" aria-live="polite" data-form-feedback></p>

          <button type="submit">Kirim</button>
          <button type="reset">Batal</button>
        </form>

        <?php if ($dataForm !== null): ?>
          <h3>Data yang Diterima Peladen</h3>

          <?php foreach ($labelData as $kunci => $label): ?>
            <p><?= e($label) ?>: <?= e($dataForm[$kunci]) ?></p>
          <?php endforeach; ?>

          <p>Minat:</p>
          <?php if (is_array($dataForm['minat']) && count($dataForm['minat']) > 0): ?>
            <ul>
              <?php foreach ($dataForm['minat'] as $topik): ?>
                <li><?= e($topik) ?></li>
              <?php endforeach; ?>
            </ul>
          <?php else: ?>
            <p>Tidak ada minat yang dipilih.</p>
          <?php endif; ?>

          <p>Pesan:</p>
          <p><?= nl2br(e($dataForm['pesan'])) ?></p>
        <?php endif; ?>
      </section>
    </main>

    <footer>
      <p>&copy; <?= date("Y") ?> <?= e($mahasiswa['nama']) ?> [<?= e($mahasiswa['nim']) ?>]</p>
    </footer>

    <script src="script.js"></script>
  </body>
</html>