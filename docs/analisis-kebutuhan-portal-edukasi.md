# Dokumen Analisis Kebutuhan Sistem
## Portal Edukasi

| Informasi Dokumen | Detail |
|---|---|
| **Nama Proyek** | Portal Edukasi |
| **Versi Dokumen** | 1.1 |
| **Tanggal** | 24 November 2026 |
| **Status** | Diperbarui |
| **Disusun Oleh** | Tim Pengembang Portal Edukasi |
| **Platform** | Web Application (Laravel 13, PHP 8.3, MySQL/MariaDB) |

---

## 1. Pendahuluan

### 1.1 Latar Belakang
Portal Edukasi adalah aplikasi web pembelajaran yang menggunakan kuis sebagai media belajar utama. Pengguna dapat membaca materi ringkas, menjelajahi katalog kuis berdasarkan kategori dan tingkat, mengerjakan kuis dengan pembatas waktu, langsung melihat pembahasan tiap soal, lalu membandingkan hasilnya melalui papan peringkat. Berbeda dengan project 02 yang berfokus pada katalog materi, komentar, dan dashboard admin, versi ini mengedepankan interaksi kuis dan umpan balik belajar instan.

### 1.2 Tujuan Dokumen
Dokumen ini bertujuan untuk:
- Mendefinisikan kebutuhan fungsional dan non-fungsional sistem.
- Menjadi acuan pengembangan, pengujian, dan evaluasi sistem.
- Menyediakan batasan ruang lingkup agar pengembangan tetap terarah.

### 1.3 Ruang Lingkup Sistem
Sistem mencakup:
- Halaman publik beranda dengan statistik, kuis populer, materi terbaru, dan peringkat singkat.
- Katalog materi dengan filter kategori dan halaman detail materi.
- Katalog kuis dengan pencarian kata kunci, filter kategori, dan filter tingkat.
- Detail kuis yang menampilkan informasi kuis, peringkat singkat, dan kuis terkait.
- Alur mengerjakan kuis: pembatas waktu, navigasi soal, palet jawaban, umpan balik, dan pembahasan.
- Pengumpulan jawaban melalui AJAX, perhitungan nilai, penyimpanan hasil dan jawaban.
- Halaman hasil dengan pembahasan tiap soal serta halaman peringkat dengan filter kuis.
- Autentikasi berbasis peran untuk `admin`, `pengajar`, dan `siswa`: form login, logout, middleware `role`, redirect per peran, dan dashboard masing-masing.
- Registrasi mandiri untuk `siswa` dan `pengajar`; pembuatan akun `admin` hanya dapat dilakukan oleh admin yang sudah login.
- Tampilan dengan palet aksen biru-ungu serta mode terang/gelap yang dapat diubah dan diingat melalui `localStorage`.

Di luar ruang lingkup saat ini:
- Pembayaran/subscription dan sertifikat.
- Kelas berjenjang, live streaming, dan aplikasi mobile native.
- Penilaian otomatis untuk soal esai/`jawaban_open` (kolom sudah disiapkan, belum dipakai).
- Validasi server-side terhadap waktu pengerjaan (timer saat ini mengandalkan session + sisi client).

### 1.4 Referensi
- Kode aplikasi: `routes/web.php`, `HomeController`, `MateriController`, `KuisController`, `PeringkatController`, `Auth\LoginController`, `Auth\RegisterController`.
- Model data: `Admin`, `Pengajar`, `Siswa`, `Materi`, `Kuis`, `Soal`, `OpsiJawaban`, `HasilKuis`, `JawabanSiswa`.
- Migrasi: `database/migrations/` dan seeder `database/seeders/DatabaseSeeder.php`.
- Diagram sistem: `docs/diagram-sistem-portal-edukasi.md`.
- Pengujian: `tests/Feature/KuisControllerTest.php`, `tests/Feature/RoleLoginTest.php`, `tests/Feature/RegisterTest.php`, `tests/Feature/ExampleTest.php`.

---

## 2. Deskripsi Umum Sistem

### 2.1 Perspektif Produk
Portal Edukasi merupakan aplikasi web berbasis Laravel dengan arsitektur MVC. Data disimpan pada MySQL/MariaDB lokal (database `Edu_quiz`), sedangkan antarmuka dibangun dengan Blade, Tailwind CSS v4, dan Vite. Interaksi kuis berjalan dengan JavaScript native: soal dirender di browser, timer dihitung dari deadline session, dan pengumpulan jawaban dikirim sebagai JSON POST dengan token CSRF.

### 2.2 Karakteristik Pengguna

| Aktor | Deskripsi | Hak Akses Utama |
|---|---|---|
| **Guest** | Pengunjung yang belum login. | Melihat beranda, materi, kuis, peringkat; mengikuti kuis dengan mengisi nama peserta. |
| **Siswa** | Pengguna terdaftar pada tabel `siswa`. | Semua hak Guest + daftar mandiri, nama peserta terisi otomatis dari guard `siswa`. |
| **Pengajar** | Pengguna pada tabel `pengajar` yang membuat materi/kuis. | Daftar mandiri, login `/pengajar`; kelola materi, kuis, soal, dan koreksi esai miliknya. |
| **Admin** | Pengguna pada tabel `admin`. | Login `/admin`; pantau seluruh data dan menambah admin lain lewat `/register/admin`. |

> Catatan: Berbeda dengan project 02 yang menggunakan satu entitas `users` dengan atribut `role`, sistem ini memisahkan `admin`, `pengajar`, dan `siswa` menjadi tiga tabel dengan guard dan provider Eloquent tersendiri. Guard siswa juga dipakai untuk mengisi `nama_peserta` otomatis; akses tiap area dijaga middleware `role:{peran}`.

### 2.3 Lingkungan Operasi

| Komponen | Spesifikasi |
|---|---|
| **Backend** | PHP 8.3+, Laravel 13 |
| **Frontend** | Blade, Tailwind CSS v4, Vite 8, JavaScript native |
| **Database** | MySQL/MariaDB lokal (`Edu_quiz`, driver `mariadb`) |
| **Web Server** | Laravel Herd / PHP built-in server |
| **Browser** | Chrome, Edge, Firefox, Safari versi modern dengan JavaScript aktif |
| **Session** | Session Laravel untuk `kuis.mulai.{id_siswa}.{id_kuis}` dan status login peran |
| **Storage** | Tidak ada upload file pada alur utama |

### 2.4 Batasan Sistem
- Daftar dan detail kuis dapat dilihat siapa saja, tetapi pengerjaan (`kuis.play`, `kuis.submit`, `kuis.hasil`) hanya untuk siswa yang login. Tamu diarahkan ke `/login/siswa` dengan intended URL kembali ke kuis.
- Nama peserta diambil otomatis dari akun siswa yang login, bukan dari input form.
- Waktu kuis dihitung dari session saat halaman `play` pertama dibuka dan diperbarui tiap detik di browser.
- Pengumpulan jawaban hanya terjadi sekali per session kuis (`terkirim` flag di JavaScript).
- Halaman hasil hanya valid jika `id_kuis` pada URL cocok dengan `id_hasil` dan `id_siswa` hasil sesuai siswa yang login; jika tidak, sistem mengembalikan 404.
- Peringkat dibatasi 50 entri, diurutkan dari `total_nilai` tertinggi lalu `selesai_at` tercepat.
- Kunci jawaban (`is_benar`) saat ini ikut dikirim ke browser untuk keperluan feedback langsung.
- Foreign key belum dibuat sebagai constraint fisik di database; relasi dijaga oleh Eloquent.
- Kolom `jawaban_open`, `skor_didapat`, dan `catatan_pengajar` mendukung skenario esai, tetapi penilaian otomatis baru berlaku untuk tipe `PG`.

### 2.5 Asumsi dan Ketergantungan
- Pengguna membuka aplikasi dengan browser modern dan JavaScript aktif.
- Token CSRF tersedia pada meta tag layout dan dikirim pada request JSON.
- Session Laravel aktif agar timer dan nama peserta dapat disimpan.
- Database sudah dimigrasi dan di-seed agar katalog kuis/materi tidak kosong.
- Koneksi ke server lokal (Herd) stabil selama pengerjaan kuis.

---

## 3. Kebutuhan Fungsional

### 3.1 Daftar Kebutuhan Fungsional

| ID | Kebutuhan | Aktor | Prioritas | Deskripsi |
|---|---|---|---:|---|
| **FR-01** | Lihat beranda & statistik | Guest, Siswa, Pengajar, Admin | Tinggi | Sistem menampilkan total kuis, soal, materi, peserta, kuis populer, materi terbaru, dan peringkat 5 teratas. |
| **FR-02** | Lihat daftar & filter materi | Guest, Siswa, Pengajar, Admin | Tinggi | Sistem menampilkan materi dengan filter kategori dan pagination 9 item. |
| **FR-03** | Lihat detail materi | Guest, Siswa, Pengajar, Admin | Tinggi | Sistem menampilkan isi materi, pengajar, kuis terkait, dan materi lain dalam kategori sama. |
| **FR-04** | Lihat daftar kuis | Guest, Siswa, Pengajar, Admin | Tinggi | Sistem menampilkan kartu kuis beserta jumlah soal dan jumlah peserta. |
| **FR-05** | Cari & filter kuis | Guest, Siswa, Pengajar, Admin | Tinggi | Sistem memfilter kuis berdasarkan `kategori`, `tingkat`, dan kata kunci `q` pada judul/deskripsi. |
| **FR-06** | Lihat detail kuis | Guest, Siswa, Pengajar, Admin | Tinggi | Sistem menampilkan deskripsi, durasi, tingkat, peringkat 3 teratas, dan kuis terkait. |
| **FR-07** | Mulai kuis dengan timer | Guest, Siswa | Tinggi | Sistem menyiapkan session waktu mulai dan menampilkan hitung mundur sesuai `durasi_menit`. |
| **FR-08** | Isi nama peserta / identitas siswa | Guest, Siswa | Tinggi | Guest mengisi nama manual; Siswa mendapat nama otomatis dari guard `siswa` dan session terakhir. |
| **FR-09** | Navigasi soal & feedback | Guest, Siswa | Tinggi | Peserta dapat berpindah soal, melihat palet jawaban, memilih opsi, langsung melihat pembahasan. |
| **FR-10** | Kumpulkan jawaban | Guest, Siswa | Tinggi | Pengumpulan manual oleh tombol atau otomatis saat waktu habis. |
| **FR-11** | Validasi submission | Sistem | Tinggi | Sistem memvalidasi `nama`, `answers`, dan memastikan opsi milik soal dalam kuis tersebut. |
| **FR-12** | Hitung nilai & skor | Sistem | Tinggi | Sistem memberi skor penuh pada jawaban benar, 0 pada jawaban salah, lalu menghitung nilai 0–100. |
| **FR-13** | Simpan hasil & jawaban | Sistem | Tinggi | Sistem menyimpan `hasil_kuis` dan membuat baris `jawaban_siswa` untuk setiap soal. |
| **FR-14** | Lihat hasil & pembahasan | Guest, Siswa | Tinggi | Halaman hasil menampilkan nilai, jumlah benar/salah, dan pembahasan tiap soal. |
| **FR-15** | Lihat peringkat | Guest, Siswa, Admin | Sedang | Sistem menampilkan peringkat global dan dapat difilter berdasarkan kuis. |
| **FR-16** | Notifikasi aksi & error | Sistem | Sedang | Sistem menampilkan pesan untuk kuis tanpa soal, nama kosong, validasi gagal, dan pengiriman gagal. |
| **FR-17** | Login & logout per peran | Admin, Pengajar, Siswa | Tinggi | Sistem memvalidasi kredensial terhadap guard peran, memisahkan sesi, dan mengarahkan ke dashboard masing-masing. |
| **FR-18** | Proteksi area peran | Sistem | Tinggi | Middleware `role` menolak tamu/peran lain dan mengarahkan ke form login peran yang diminta. |
| **FR-19** | Kelola konten & akun | Pengajar, Admin | Sedang | Pengajar mengelola materi/kuis/soal serta koreksi esai; admin melihat seluruh kuis dan hasil peserta. |
| **FR-20** | Registrasi per peran | Guest, Admin | Tinggi | Siswa dan pengajar mendaftar mandiri; admin yang login dapat menambah admin lain. Email unik per tabel peran, password hash, dan auto-login untuk peran publik. |
| **FR-21** | Mode terang & gelap | Semua peran | Sedang | Pengguna mengubah tema lewat tombol di header/halaman auth; pilihan disimpan dan diterapkan sebelum halaman dirender. |

### 3.2 Spesifikasi Kebutuhan Fungsional Utama

#### FR-01 - Beranda
- **Proses:** `HomeController@index` menghitung `Kuis::count()`, `Soal::count()`, `Materi::count()`, dan `HasilKuis::distinct()->count('nama_peserta')`.
- **Output:** statistik, 6 kuis terbaru dengan `withCount('soal', 'hasilKuis')`, 3 materi terbaru, dan 5 peringkat teratas.

#### FR-02/03 - Materi
- **Input:** `kategori` (opsional, harus salah satu kunci `Kuis::KATEGORI`).
- **Proses:** validasi filter, query `Materi` dengan `when()`, `latest()`, `paginate(9)`, `withQueryString()`.
- **Output:** katalog materi dan detail materi yang memuat `pengajar`, `kuisTerkait`, dan `materiLain`.

#### FR-04/05/06 - Kuis
- **Input:** `kategori`, `tingkat`, `q`.
- **Validasi:** `kategori` dalam daftar `Kuis::KATEGORI`; `tingkat` dalam `Kuis::TINGKAT`; `q` string maksimal 100 karakter.
- **Proses:** filter dengan `when()`, pencarian `LIKE` pada `judul_kuis` atau `deskripsi`, urutkan terbaru, paginate 9.
- **Output:** daftar kuis, detail kuis, kuis terkait, dan peringkat 3 teratas untuk kuis tersebut.

#### FR-07/09/10 - Pengerjaan Kuis
- **Prasyarat:** kuis memiliki minimal satu soal; jika tidak, redirect ke detail dengan pesan error.
- **Proses:** session `kuis.mulai.{id_kuis}` dibuat sekali; data soal dan opsi di-*eager load* lalu dikirim ke view dalam bentuk JSON.
- **Aturan:** timer berhenti saat `selesai_at`/deadline tercapai; JavaScript memanggil `kumpulkan(true)` otomatis.
- **Output:** kartu soal, umpan balik benar/salah, pembahasan, palet navigasi, dan tombol kumpulkan.

#### FR-11/12/13 - Submission & Penilaian
- **Input:** `nama` (required, string, maksimal 60), `answers` (array opsional; tiap nilai nullable integer dan harus ada di `opsi_jawaban.id_opsi`).
- **Proses khusus:**
  - Hanya jawaban dengan `id_soal` milik kuis yang diproses.
  - Setiap soal tetap mendapat satu baris jawaban, termasuk yang tidak dijawab (`id_opsi` null, skor 0).
  - `skor_didapat = bobot_nilai` jika opsi terpilih `is_benar`, jika tidak 0.
  - `total_nilai = round(totalSkor / totalBobot * 100, 2)`.
  - Status hasil diatur `Selesai` dan `selesai_at = now()`.
- **Output:** JSON berisi URL redirect ke halaman hasil; session waktu mulai dihapus dan nama disimpan.

#### FR-14/15 - Hasil & Peringkat
- **Validasi hasil:** `abort_unless($hasil->id_kuis === $kuis->id_kuis, 404)`.
- **Peringkat:** hanya hasil berstatus `Selesai`, diurutkan `total_nilai DESC`, `selesai_at ASC`, dibatasi 50; filter opsional berdasarkan `id_kuis`.

---

## 4. Kebutuhan Non-Fungsional

| ID | Kategori | Kebutuhan | Target/Ukuran |
|---|---|---|---|
| **NFR-01** | Keamanan | Password disimpan sebagai hash. | Cast `hashed` pada model `Admin`, `Pengajar`, `Siswa`; seeder memakai `Hash::make`. |
| **NFR-02** | Keamanan | Proteksi CSRF pada mutasi data. | Form/JS mengirim token CSRF; `POST submit` menerima `X-CSRF-TOKEN`. |
| **NFR-03** | Keamanan | Input divalidasi sebelum diproses. | Validasi server-side pada filter kuis/materi dan submission kuis. |
| **NFR-04** | Keamanan | Hasil tidak bisa disalahpasangkan. | Halaman hasil memastikan `id_kuis` cocok, jika tidak mengembalikan 404. |
| **NFR-05** | Kinerja | Query kuis efisien. | `withCount('soal', 'hasilKuis')`, eager loading `soal.opsiJawaban`, paginate 9. |
| **NFR-06** | Kinerja | Halaman utama cepat. | Target < 3 detik pada lingkungan lokal/hosting standar. |
| **NFR-07** | Usability | Antarmuka responsif. | Dapat dipakai di desktop dan mobile dengan Tailwind CSS. |
| **NFR-08** | Usability | Umpan balik belajar langsung. | Pembahasan tampil segera setelah opsi dipilih; palet menunjukkan progres. |
| **NFR-09** | Reliability | Session kuis bersih setelah selesai. | `kuis.mulai.{id}` dihapus setelah submit berhasil; nama terakhir tetap tersimpan. |
| **NFR-10** | Maintainability | Kode mengikuti struktur Laravel. | Pemisahan Controller, Model, View, Route, Migration, Seeder, dan Test. |
| **NFR-11** | Compatibility | Browser modern. | Chrome/Edge/Firefox/Safari terbaru dengan JavaScript aktif. |
| **NFR-12** | Availability | Sistem dapat diakses saat server aktif. | Target mengikuti ketersediaan Laravel Herd/server produksi. |
| **NFR-13** | Usability | Tema konsisten dan bebas kedip saat memuat. | Kelas `.dark` diterapkan dari inline script sebelum CSS; kontras teks dan kartu dijaga di kedua mode. |

---

## 5. Kebutuhan Data

### 5.1 Entitas Data Utama

| Entitas | Atribut Utama | Keterangan |
|---|---|---|
| **admin** | id_admin, nama, email, password, timestamps | Akun administrator dengan akses seluruh konten dan hasil. |
| **pengajar** | id_pengajar, nama, email, password, timestamps | Akun pengajar pembuat materi/kuis. |
| **siswa** | id_siswa, nama, email, password, timestamps | Akun siswa; opsional untuk peserta kuis. |
| **materi** | id_materi, id_pengajar, judul, deskripsi, kategori, isi, durasi_baca, icon, timestamps | Materi belajar ringkas. |
| **kuis** | id_kuis, id_pengajar, judul_kuis, deskripsi, kategori, tingkat, durasi_menit, icon, timestamps | Paket kuis. |
| **soal** | id_soal, id_kuis, pertanyaan, jenis_soal, bobot_nilai, penjelasan, urutan, timestamps | Pertanyaan dalam kuis. |
| **opsi_jawaban** | id_opsi, id_soal, teks_opsi, is_benar, timestamps | Pilihan jawaban beserta kunci. |
| **hasil_kuis** | id_hasil, id_siswa, id_kuis, nama_peserta, total_nilai, benar_count, salah_count, status, selesai_at, timestamps | Rekap hasil pengerjaan. |
| **jawaban_siswa** | id_jawaban, id_hasil, id_siswa, id_soal, id_opsi, jawaban_open, is_benar, skor_didapat, catatan_pengajar, timestamps | Detail jawaban per soal. |

Data awal hasil seeder: 1 admin, 3 pengajar, 2 siswa, 7 materi, 8 kuis, 40 soal, 160 opsi jawaban, dan 6 hasil contoh untuk peringkat.

### 5.2 Relasi Data
- `pengajar (1) -> (N) materi`
- `pengajar (1) -> (N) kuis`
- `kuis (1) -> (N) soal`
- `soal (1) -> (N) opsi_jawaban`
- `siswa (0..1) -> (N) hasil_kuis`
- `kuis (1) -> (N) hasil_kuis`
- `hasil_kuis (1) -> (N) jawaban_siswa`
- `siswa (0..1) -> (N) jawaban_siswa`
- `soal (1) -> (N) jawaban_siswa`
- `opsi_jawaban (1) -> (N) jawaban_siswa`

### 5.3 Aturan Integritas Data
- `id_siswa` pada `hasil_kuis` dan `jawaban_siswa` bersifat nullable di skema (data lama), tetapi setiap hasil baru wajib diisi dari akun siswa yang login.
- `id_pengajar` pada `materi` dan `kuis` boleh NULL.
- `id_opsi` pada `jawaban_siswa` boleh NULL ketika soal tidak dijawab atau untuk jawaban esai.
- `bobot_nilai`, `total_nilai`, dan `skor_didapat` menggunakan `decimal(6,2)`.
- `urutan` menentukan tampilan soal; relasi `Kuis::soal()` sudah mengurutkan `urutan` lalu `id_soal`.
- Status hasil memakai konstanta `Sedang Mengerjakan`, `Menunggu Koreksi`, dan `Selesai`.
- Foreign key saat ini berupa kolom `foreignId` + index, belum `->constrained()`; integritas perlu diperkuat di migrasi atau dijamin oleh aplikasi.

---

## 6. Kebutuhan Antarmuka

### 6.1 Antarmuka Pengguna
- **Beranda**: hero, statistik, kuis populer, materi terbaru, dan peringkat singkat.
- **Katalog Materi**: filter kategori, kartu materi, pagination.
- **Detail Materi**: judul, deskripsi, isi, informasi pengajar, kuis terkait, materi lain.
- **Katalog Kuis**: form pencarian, filter kategori/tingkat, kartu kuis dengan jumlah soal dan peserta.
- **Detail Kuis**: deskripsi, metadata, peringkat 3 teratas, kuis terkait, tombol mulai.
- **Halaman Kuis**: timer, progress bar, kartu soal, opsi jawaban, feedback pembahasan, palet navigasi, input nama, dan tombol kumpulkan.
- **Halaman Hasil**: nilai, jumlah benar/salah, serta daftar pembahasan per soal.
- **Peringkat**: tabel peringkat dengan filter kuis.
- **Login per peran**: pilihan Admin/Pengajar/Siswa, form email & password, akun demo, dan tautan ke kuis publik.
- **Registrasi**: pilihan Siswa/Pengajar, field nama, email, password, dan konfirmasi; tautan ke login serta catatan pembatasan admin.
- **Tombol tema**: ikon bulan/matahari pada header dan halaman auth untuk beralih mode terang/gelap.
- **Dashboard peran**: navigasi panel, statistik, dan tautan modul sesuai hak akses.

### 6.2 Antarmuka Perangkat Keras
- Tidak ada kebutuhan perangkat keras khusus. Sistem diakses melalui PC/laptop/HP.

### 6.3 Antarmuka Perangkat Lunak
- MySQL/MariaDB sebagai penyimpanan data relasional (database `Edu_quiz`).
- Laravel Session untuk timer dan nama peserta.
- Blade + Tailwind CSS untuk tampilan; JavaScript native untuk interaksi kuis.

### 6.4 Antarmuka Komunikasi
- HTTP/HTTPS untuk akses web.
- Request JSON `POST /kuis/{kuis}/selesai` dengan CSRF token untuk pengumpulan jawaban.
- Protokol MySQL melalui PDO (driver `mariadb` untuk MariaDB 10.4 lokal).

---

## 7. Use Case Ringkas

| Kode | Use Case | Aktor | Hasil |
|---|---|---|---|
| UC-01 | Melihat beranda & statistik | Guest/Siswa/Pengajar/Admin | Statistik, kuis populer, materi terbaru, peringkat tampil |
| UC-02 | Menjelajahi & memfilter materi | Guest/Siswa/Pengajar/Admin | Daftar dan detail materi sesuai filter |
| UC-03 | Menjelajahi & memfilter kuis | Guest/Siswa/Pengajar/Admin | Daftar dan detail kuis sesuai filter |
| UC-04 | Mengikuti kuis dengan timer | Guest/Siswa | Soal, opsi, feedback, dan pembahasan tampil |
| UC-05 | Mengumpulkan jawaban & menghitung nilai | Guest/Siswa | Hasil tersimpan dan nilai dihitung |
| UC-06 | Melihat hasil & pembahasan | Guest/Siswa | Halaman hasil menampilkan skor dan pembahasan |
| UC-07 | Melihat peringkat | Guest/Siswa/Admin | Daftar peringkat global/per kuis tampil |
| UC-08 | Login, logout, dan mengelola konten per peran | Admin/Pengajar/Siswa | Sesuai peran: dashboard admin, pengelolaan pengajar, riwayat siswa |
| UC-09 | Mendaftar sebagai siswa atau pengajar | Guest | Akun dibuat, login otomatis, dan pengguna masuk ke dashboard perannya |
| UC-10 | Menambah akun admin | Admin | Admin baru tersimpan dan admin pembuat tetap memegang sesinya |
| UC-11 | Mengganti mode terang/gelap | Semua peran | Tema berubah langsung dan tetap tersimpan saat halaman dibuka kembali |

---

## 8. Kriteria Penerimaan

| ID | Kriteria Penerimaan | Terkait |
|---|---|---|
| AC-01 | Guest dapat membuka beranda dan melihat judul portal serta daftar kuis. | FR-01, FR-04 |
| AC-02 | Filter kategori kuis menampilkan hanya kuis pada kategori terpilih. | FR-05 |
| AC-03 | Halaman pengerjaan kuis menampilkan soal dan indikator sisa waktu. | FR-07, FR-09 |
| AC-04 | Submission dengan 1 jawaban benar dan 1 salah menghasilkan nilai 50. | FR-11, FR-12, FR-13 |
| AC-05 | Nama peserta kosong ditolak dengan error validasi dan tidak menyimpan hasil. | FR-08, FR-11 |
| AC-06 | Halaman hasil untuk kuis lain mengembalikan 404. | FR-14 |
| AC-07 | Halaman materi dan peringkat dapat dibuka tanpa error. | FR-02, FR-15 |
| AC-08 | Tampilan kuis dapat dipakai di desktop dan mobile tanpa error konsol. | NFR-07, NFR-11 |
| AC-09 | Tamu yang membuka dashboard peran diarahkan ke form login peran tersebut. | FR-17, FR-18 |
| AC-10 | Login berhasil mengarahkan ke dashboard masing-masing dan kredensial salah ditolak. | FR-17 |
| AC-11 | Siswa yang login tidak dapat membuka area admin maupun pengajar. | FR-18 |
| AC-12 | Siswa/pengajar yang mendaftar langsung login; email duplikat dan password tidak cocok ditolak. | FR-20 |
| AC-13 | Tamu tidak dapat membuka/mengirim form register admin, sedangkan admin dapat menambah admin lain. | FR-18, FR-20 |
| AC-14 | Tombol tema mengubah tampilan dan preferensi tetap tersimpan setelah memuat ulang. | FR-21, NFR-13 |

---

## 9. Risiko dan Rekomendasi

| Risiko | Dampak | Rekomendasi |
|---|---|---|
| Timer dan kunci jawaban dikirim ke browser | Peserta dapat memanipulasi waktu atau membaca `is_benar` lewat devtools | Pindahkan validasi deadline ke server saat submit dan kirim feedback pembahasan dari server setelah jawaban terkirim. |
| Guest bebas mengisi nama di peringkat | Nama peringkat dapat tidak valid atau menyamar | Batasi panjang/format dan untuk peringkat resmi minta peserta login sebagai siswa. |
| Foreign key belum berupa constraint DB | Data yatim dapat masuk jika ada bug aplikasi | Tambahkan `->constrained()->cascadeOnDelete()` pada migrasi baru. |
| Kredensial demo diketahui publik | Akun demo dapat disalahgunakan di lingkungan produksi | Nonaktifkan/hapus akun demo dan ubah password sebelum deployment. |
| Koreksi esai masih manual | Skor esai bergantung pengajar dan dapat tertunda | Tambahkan penilaian otomatis atau pengingat koreksi. |
| Kredensial database tersimpan di `.env` lokal | Kebocoran `.env` memberi akses ke database | Jangan commit `.env`, batasi hak user DB, dan pindahkan kredensial ke secret manager saat produksi. |
| Tidak ada backup otomatis | Risiko kehilangan data hasil kuis | Jadwalkan backup database secara berkala. |

---

## 10. Kesimpulan

Portal Edukasi telah memiliki kebutuhan inti yang jelas: penyajian materi, katalog kuis, pengerjaan kuis bertimer dengan pembahasan instan, pencatatan hasil, peringkat, akses login per peran, registrasi siswa/pengajar, pembuatan admin oleh admin, serta tema terang/gelap. Implementasi saat ini memenuhi alur belajar utama sekaligus memisahkan area admin, pengajar, dan siswa melalui guard serta middleware peran. Rangkaian pengujian otomatis berjumlah 50 test dengan 155 assertions seluruhnya lulus. Prioritas pengembangan berikutnya adalah mengamankan timer dan kunci jawaban, memperkuat integritas foreign key, dan mengganti kredensial demo sebelum aplikasi dipakai secara publik.
