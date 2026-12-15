// Navigasi responsif.
const navToggle = document.getElementById("navToggle");
const navMenu = document.getElementById("navMenu");

if (navToggle && navMenu) {
  navToggle.addEventListener("click", () => {
    const isOpen = navMenu.classList.toggle("nav-open");
    navToggle.setAttribute("aria-expanded", String(isOpen));
    navToggle.setAttribute(
      "aria-label",
      isOpen ? "Tutup navigasi" : "Buka navigasi",
    );
  });
}

// Validasi formulir Kontak.
// Formulir dikenali dari atribut data-validation="contact",
// dan pesan umpan balik dari atribut data-form-feedback.
const contactForms = document.querySelectorAll(
  'form[data-validation="contact"]',
);

contactForms.forEach((contactForm) => {
  const formFeedback = contactForm.querySelector("[data-form-feedback]");

  const ambilInput = (nama) => contactForm.elements.namedItem(nama);

  const aturPesan = (teks, kelas) => {
    if (formFeedback) {
      formFeedback.textContent = teks;
      formFeedback.className = kelas;
    }
  };

  contactForm.addEventListener("submit", (event) => {
    // Mencegah pengiriman otomatis sebelum seluruh validasi selesai.
    event.preventDefault();

    const nama = ambilInput("nama").value.trim();
    const email = ambilInput("email").value.trim();
    const semesterInput = ambilInput("semester");
    const semester = Number(semesterInput.value);
    const tanggal = ambilInput("tanggal").value;
    const prodi = ambilInput("prodi").value;
    const pesan = ambilInput("pesan").value.trim();

    const jenisPesan = contactForm.querySelector(
      'input[name="jenis_pesan"]:checked',
    );

    // indexGet.php memakai name="minat", index.php memakai name="minat[]".
    const topikDipilih = contactForm.querySelectorAll(
      'input[name="minat"]:checked, input[name="minat[]"]:checked',
    );

    const tampilkanKesalahan = (teks) => aturPesan(teks, "form-feedback-error");

    aturPesan("", "form-feedback");

    if (nama.length < 3 || nama.length > 50) {
      tampilkanKesalahan("Nama lengkap harus diisi 3 sampai 50 karakter.");
      return;
    }

    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
      tampilkanKesalahan("Masukkan alamat email yang valid.");
      return;
    }

    if (
      semesterInput.value.trim() === "" ||
      !Number.isInteger(semester) ||
      semester < 1 ||
      semester > 14
    ) {
      tampilkanKesalahan("Semester harus diisi dengan angka 1 sampai 14.");
      return;
    }

    if (tanggal === "") {
      tampilkanKesalahan("Tanggal kunjungan harus diisi.");
      return;
    }

    if (!jenisPesan) {
      tampilkanKesalahan("Pilih jenis pesan.");
      return;
    }

    if (topikDipilih.length === 0) {
      tampilkanKesalahan("Pilih minimal satu topik yang diminati.");
      return;
    }

    if (prodi === "") {
      tampilkanKesalahan("Pilih program studi.");
      return;
    }

    if (pesan.length === 0 || pesan.length > 300) {
      tampilkanKesalahan("Pesan harus diisi dan maksimal 300 karakter.");
      return;
    }

    aturPesan("Form berhasil divalidasi.", "form-feedback-success");

    // Mengirim formulir setelah seluruh validasi JavaScript berhasil.
    // HTMLFormElement.submit() tidak memicu event submit kembali.
    contactForm.submit();
  });

  contactForm.addEventListener("reset", () => {
    aturPesan("", "form-feedback");
  });

  contactForm.addEventListener("input", () => {
    aturPesan("", "form-feedback");
  });
});