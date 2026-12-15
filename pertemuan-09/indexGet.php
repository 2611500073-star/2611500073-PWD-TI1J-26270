<?php
// P9: demonstrasi metode GET dengan larik superglobal $_GET.

// Mengamankan keluaran HTML.
function e($nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

// Mengubah nilai parameter (teks atau larik) menjadi teks yang aman ditampilkan.
function tampilkanNilai($nilai): string
{
    if (is_array($nilai)) {
        return implode(", ", array_filter($nilai, 'is_scalar'));
    }
    return (string) $nilai;
}

$namaMahasiswa = "Selsen Aldiansyah";
$nim = "2611500073";
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Demonstrasi GET - Profil Mahasiswa</title>
    <link rel="stylesheet" href="style.css" />
  </head>

  <body>
    <header>
      <div class="header-top">
        <h1>Demonstrasi Formulir GET</h1>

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
          <li><a href="index.php">Halaman Utama (POST)</a></li>
          <li><a href="#contact">Formulir GET</a></li>
        </ul>
      </nav>
    </header>

    <main>
      <section id="contact">
        <h2>Kontak (GET)</h2>

        <form
          id="contactForm"
          action="indexGet.php"
          method="get"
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

            <input
              type="radio"
              id="pertanyaan"
              name="jenis_pesan"
              value="pertanyaan"
              required />
            <label for="pertanyaan">Pertanyaan</label>

            <input type="radio" id="saran" name="jenis_pesan" value="saran" />
            <label for="saran">Saran</label>
          </fieldset>

          <fieldset class="form-group">
            <legend>Topik yang Diminati</legend>

            <input type="checkbox" id="minat-html" name="minat" value="HTML" />
            <label for="minat-html">HTML</label>

            <input type="checkbox" id="minat-css" name="minat" value="CSS" />
            <label for="minat-css">CSS</label>
          </fieldset>

          <div class="form-group">
            <label for="prodi">Program Studi</label>
            <select class="input-form" id="prodi" name="prodi" required>
              <option value="">-- Pilih Program Studi --</option>
              <option value="SI">Sistem Informasi</option>
              <option value="TI">Teknik Informatika</option>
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

        <?php if (!empty($_GET)): ?>
          <h3>Parameter GET yang Diterima</h3>
          <ul>
            <?php foreach ($_GET as $kunci => $nilai): ?>
              <li><?= e($kunci) ?>: <?= e(tampilkanNilai($nilai)) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </section>
    </main>

    <footer>
      <p>&copy; <?= date("Y") ?> <?= e($namaMahasiswa) ?> [<?= e($nim) ?>]</p>
    </footer>

    <script src="script.js"></script>
  </body>
</html>