# Dokumen Rancangan Sistem hingga Laporan Akhir
## Portal Edukasi

| Informasi Dokumen | Detail |
|---|---|
| **Nama Proyek** | Portal Edukasi |
| **Versi Dokumen** | 1.1 |
| **Tanggal** | 24 November 2026 |
| **Status** | Draft |
| **Platform** | Web Application |
| **Referensi** | `docs/analisis-kebutuhan-portal-edukasi.md`, `docs/diagram-sistem-portal-edukasi.md` |

---

## 2. Rancangan Sistem

### 2.1 Tujuan Rancangan
Rancangan sistem menjabarkan kebutuhan pada dokumen analisis menjadi desain arsitektur, data, proses, antarmuka, dan keamanan yang dapat diimplementasikan. Fokus utama rancangan ini adalah alur belajar berbasis kuis: mulai dari membaca materi, mengerjakan soal bertimer, mendapat pembahasan, hingga tampil di peringkat. Pembaruan berikutnya menambahkan lapisan autentikasi dan otorisasi per peran (`admin`, `pengajar`, `siswa`), registrasi, serta tema terang/gelap.

### 2.2 Arsitektur Sistem
Sistem menggunakan arsitektur **MVC (Model-View-Controller)** Laravel.

| Layer | Komponen | Tanggung Jawab |
|---|---|---|
| **Presentation (View)** | Blade, Tailwind CSS v4, JavaScript native | Menampilkan beranda, katalog, halaman kuis, hasil, peringkat, dan interaksi timer/palet jawaban. |
| **Application (Controller)** | `HomeController`, `MateriController`, `KuisController`, `PeringkatController`, `Auth\LoginController`, `Auth\RegisterController`, controller `Admin/`, `Pengajar/`, `Siswa/` | Menerima request, memvalidasi filter/submission, mengorkestrasi penilaian, mengelola login/logout/registrasi, mengembalikan view/JSON. |
| **Middleware** | `EnsureRole` (alias `role`) | Memeriksa guard peran, menyimpan intended URL, dan mengarahkan tamu ke form login peran. |
| **Domain/Data (Model)** | `Materi`, `Kuis`, `Soal`, `OpsiJawaban`, `HasilKuis`, `JawabanSiswa`, `Admin`, `Pengajar`, `Siswa` | Representasi data, relasi Eloquent, helper perhitungan skor dan waktu. |
| **Persistence** | MySQL/MariaDB (database `Edu_quiz`), Laravel Session | Penyimpanan data relasional dan state session kuis/nama peserta. |
| **Client Logic** | JavaScript di `kuis/play.blade.php` dan `resources/js/app.js` | Render soal, timer, feedback, palet, request JSON submit, menu mobile, dan pergantian tema. |

```mermaid
flowchart LR
    U[Pengguna Browser] -->|HTTP/HTTPS| R[Routes web.php]
    R -->|area peran| M[Middleware role]
    M --> C[Controllers]
    R -->|rute publik| C
    C --> V[Blade Views]
    C --> M[Eloquent Models]
    M --> DB[(MySQL/MariaDB)]
    C --> S[(Laravel Session)]
    V --> JS[JavaScript: timer, palet, feedback]
    JS -->|POST JSON + CSRF| R
    V --> U
```

### 2.3 Rancangan Basis Data

#### Tabel `admin`
| Field | Tipe | Keterangan |
|---|---|---|
| id_admin | bigint PK | ID admin |
| nama | string | Nama admin |
| email | string unique | Email login |
| password | string | Password hash |
| timestamps | timestamp | created_at, updated_at |

#### Tabel `pengajar`
| Field | Tipe | Keterangan |
|---|---|---|
| id_pengajar | bigint PK | ID pengajar |
| nama | string | Nama pengajar |
| email | string unique | Email login |
| password | string | Password hash |
| timestamps | timestamp | created_at, updated_at |

#### Tabel `siswa`
| Field | Tipe | Keterangan |
|---|---|---|
| id_siswa | bigint PK | ID siswa |
| nama | string | Nama siswa |
| email | string unique | Email login |
| password | string | Password hash |
| timestamps | timestamp | created_at, updated_at |

#### Tabel `materi`
| Field | Tipe | Keterangan |
|---|---|---|
| id_materi | bigint PK | ID materi |
| id_pengajar | bigint FK nullable | Pengajar pembuat materi |
| judul | string | Judul materi |
| deskripsi | text | Ringkasan materi |
| kategori | string indexed | Kategori materi |
| isi | longtext | Konten HTML materi |
| durasi_baca | int default 5 | Estimasi durasi baca |
| icon | string default emoji | Ikon tampilan |
| timestamps | timestamp | created_at, updated_at |

#### Tabel `kuis`
| Field | Tipe | Keterangan |
|---|---|---|
| id_kuis | bigint PK | ID kuis |
| id_pengajar | bigint FK nullable | Pengajar pembuat kuis |
| judul_kuis | string | Judul kuis |
| deskripsi | text nullable | Deskripsi kuis |
| kategori | string indexed | Kategori kuis |
| tingkat | string default `Dasar` | Dasar/Menengah/Lanjutan |
| durasi_menit | int default 15 | Durasi pengerjaan |
| icon | string default emoji | Ikon tampilan |
| timestamps | timestamp | created_at, updated_at |

#### Tabel `soal`
| Field | Tipe | Keterangan |
|---|---|---|
| id_soal | bigint PK | ID soal |
| id_kuis | bigint FK indexed | Kuis pemilik soal |
| pertanyaan | text | Teks pertanyaan |
| jenis_soal | string default `PG` | Jenis soal |
| bobot_nilai | decimal(6,2) default 10 | Bobot nilai soal |
| penjelasan | text nullable | Pembahasan |
| urutan | int default 0 | Urutan tampil |
| timestamps | timestamp | created_at, updated_at |

#### Tabel `opsi_jawaban`
| Field | Tipe | Keterangan |
|---|---|---|
| id_opsi | bigint PK | ID opsi |
| id_soal | bigint FK indexed | Soal pemilik opsi |
| teks_opsi | text | Teks pilihan jawaban |
| is_benar | boolean default false | Penanda kunci jawaban |
| timestamps | timestamp | created_at, updated_at |

#### Tabel `hasil_kuis`
| Field | Tipe | Keterangan |
|---|---|---|
| id_hasil | bigint PK | ID hasil |
| id_siswa | bigint FK nullable | Siswa terkait, wajib diisi untuk hasil baru |
| id_kuis | bigint FK indexed | Kuis yang dikerjakan |
| nama_peserta | string | Nama tampil di hasil/peringkat |
| total_nilai | decimal(6,2) default 0 | Nilai akhir 0–100 |
| benar_count | int default 0 | Jumlah jawaban benar |
| salah_count | int default 0 | Jumlah jawaban salah |
| status | string default `Sedang Mengerjakan` | Status hasil |
| selesai_at | timestamp nullable | Waktu selesai |
| timestamps | timestamp | created_at, updated_at |

#### Tabel `jawaban_siswa`
| Field | Tipe | Keterangan |
|---|---|---|
| id_jawaban | bigint PK | ID jawaban |
| id_hasil | bigint FK indexed | Hasil terkait |
| id_siswa | bigint FK nullable | Siswa terkait, wajib diisi untuk jawaban baru |
| id_soal | bigint FK | Soal yang dijawab |
| id_opsi | bigint FK nullable | Opsi terpilih, NULL jika kosong |
| jawaban_open | text nullable | Cadangan jawaban esai |
| is_benar | boolean default false | Status kebenaran |
| skor_didapat | decimal(6,2) nullable | Skor per soal |
| catatan_pengajar | text nullable | Catatan koreksi |
| timestamps | timestamp | created_at, updated_at |

**Relasi:** `pengajar 1-N materi`, `pengajar 1-N kuis`, `kuis 1-N soal`, `soal 1-N opsi_jawaban`, `hasil_kuis 1-N jawaban_siswa`, `siswa 0..1-N hasil_kuis`, `siswa 0..1-N jawaban_siswa`. Tabel Laravel `users`, `cache`, dan `jobs` tetap ada dari scaffold tetapi tidak dipakai alur aplikasi. Foreign key saat ini bersifat logis pada Eloquent, bukan constraint fisik database.

### 2.4 Rancangan Proses

| Proses | Input | Proses Utama | Output |
|---|---|---|---|
| Beranda | - | Hitung statistik, eager count relasi, ambil peringkat 5 | Statistik dan ringkasan konten |
| Jelajahi materi | kategori | Validasi filter, query Materi, paginate 9 | Daftar/detail materi |
| Jelajahi kuis | kategori, tingkat, q | Validasi filter, query LIKE, withCount, paginate 9 | Daftar/detail kuis |
| Mulai kuis | id_kuis | Cek keberadaan soal, buat session mulai | Halaman kuis dengan deadline |
| Jawab soal | id_soal, id_opsi | Render opsi + pembahasan di browser, palet progres | Feedback langsung |
| Submit jawaban | nama, answers array | Validasi, filter jawaban milik kuis, hitung skor & nilai | JSON redirect ke hasil |
| Simpan hasil | hasil + jawaban | `HasilKuis::create`, `jawaban()->create()` per soal | Data tersimpan |
| Lihat hasil | id_kuis, id_hasil | Cek kecocokan kuis, eager load pembahasan | Halaman hasil |
| Peringkat | id_kuis opsional | Filter status Selesai, urut nilai & waktu, limit 50 | Tabel peringkat |
| Login peran | role, email, password | Validasi role, `Auth::guard(role)->attempt`, regenerate session | Redirect ke dashboard peran |
| Akses area peran | URL `/admin`, `/pengajar`, `/siswa` | Middleware `role` mengecek guard; tamu disimpan intended URL | Dashboard atau redirect ke form login |
| Register publik | role, nama, email, password, konfirmasi | `RegisterRequest` cek unik per tabel & `confirmed`, hash otomatis, auto-login | Redirect ke dashboard siswa/pengajar |
| Tambah admin | role `admin`, data admin baru | Rute `/register/admin` dengan middleware `role:admin`; admin pembuat tetap login | Admin baru tersimpan, kembali ke dashboard admin |
| Ganti tema | preferensi di `localStorage` | Inline script sebelum paint + toggle `.dark` di `<html>` | Mode terang/gelap konsisten di seluruh halaman |

### 2.5 Rancangan Antarmuka

| Halaman | Komponen Utama | Akses |
|---|---|---|
| Beranda | Hero, statistik, kuis populer, materi terbaru, peringkat singkat | Semua |
| Materi | Filter kategori, kartu materi, pagination | Semua |
| Detail Materi | Judul, isi, pengajar, kuis terkait, materi lain | Semua |
| Kuis | Filter kategori/tingkat, pencarian, kartu kuis, pagination | Semua |
| Detail Kuis | Metadata, peringkat 3, kuis terkait, tombol mulai | Semua |
| Halaman Kuis | Timer, progress, soal, opsi, feedback, palet, input nama, submit | Guest/Siswa |
| Hasil | Nilai, benar/salah, pembahasan per soal | Guest/Siswa |
| Peringkat | Filter kuis, tabel 50 teratas | Semua |
| Login per peran | Pilihan peran, form email/password, akun demo, tautan daftar | Guest |
| Register per peran | Pilihan Siswa/Pengajar, form nama/email/password/konfirmasi | Guest |
| Register admin | Form admin baru + catatan akses terbatas | Admin |
| Tombol tema | Ikon bulan/matahari di header dan halaman auth | Semua peran |
| Dashboard Admin | Statistik pengajar/siswa/kuis/hasil, daftar kuis & hasil | Admin |
| Dashboard Pengajar | Statistik materi/kuis/esai/peserta, form materi/kuis/soal, koreksi | Pengajar |
| Dashboard Siswa | Statistik, aktivitas terakhir, materi, kuis, riwayat nilai | Siswa |

### 2.6 Rancangan Keamanan
- **Validasi:** `Rule::in` untuk kategori/tingkat, `string|max:100` untuk pencarian, `required|string|max:60` untuk nama, `exists:opsi_jawaban,id_opsi` untuk jawaban.
- **CSRF:** token CSRF dikirim melalui header `X-CSRF-TOKEN` pada request JSON submit.
- **Password:** hash dengan cast `hashed` dan `Hash::make` pada seeder.
- **Otorisasi hasil:** `abort_unless` memastikan hasil milik kuis yang sama.
- **Otorisasi peran:** middleware `role:{peran}` memeriksa guard session yang sesuai; peran lain tidak dapat masuk area tersebut.
- **Registrasi admin:** `/register/admin` berada di belakang middleware `role:admin`; tamu dan peran lain dialihkan ke form login admin.
- **Validasi register:** email unik per tabel peran, password `min:8` + `confirmed`, dan cast `hashed` pada model.
- **Otorisasi konten:** pengajar hanya mengubah materi/kuis miliknya melalui `authorizeOwner()` dengan pengecekan `id_pengajar`.
- **Batasan submit:** jawaban dari soal di luar kuis diabaikan; flag `terkirim` mencegah double submit di sisi klien.
- **Perlu diperkuat:** validasi deadline di server, penyembunyian kunci jawaban dari response halaman kuis, dan constraint foreign key di database.

---

## 3. Pengembangan Aplikasi

### 3.1 Metodologi Pengembangan
Pengembangan menggunakan pendekatan iteratif/incremental sederhana:
1. Analisis kebutuhan.
2. Perancangan sistem dan diagram.
3. Implementasi fitur inti (materi, kuis, submission, peringkat).
4. Implementasi autentikasi peran, middleware, dashboard, dan view pengelolaan.
5. Pengujian dan perbaikan bug.
6. Penyempurnaan UI/UX dan konten seeder.
7. Dokumentasi final.

### 3.2 Lingkungan Pengembangan

| Item | Detail |
|---|---|
| OS | Windows |
| Local Server | Laravel Herd (`http://portal-edukasi1.test`) |
| PHP | 8.3+ |
| Framework | Laravel 13 |
| Database | MySQL/MariaDB (`Edu_quiz`, driver `mariadb`, 127.0.0.1:3306) |
| Frontend | Tailwind CSS v4, Vite 8, JavaScript native |
| Package Manager | Composer, npm |
| Testing | Pest 5 / PHPUnit |

### 3.3 Struktur Proyek

| Path | Fungsi |
|---|---|
| `app/Models/` | Model domain kuis dan akun |
| `app/Http/Controllers/` | Controller publik dan peran (`Admin/`, `Pengajar/`, `Siswa/`, `Auth/`) |
| `app/Http/Middleware/EnsureRole.php` | Penjaga akses area peran |
| `app/Http/Requests/Pengajar/` | Validasi form kuis, materi, soal, dan opsi |
| `app/Http/Requests/Auth/RegisterRequest.php` | Validasi registrasi per peran |
| `routes/web.php` | Route publik, login/logout, register, dan route area peran |
| `resources/views/` | Blade layout, auth, admin, pengajar, siswa, kuis, materi, peringkat, partials tema |
| `resources/views/partials/theme-init.blade.php` | Terapkan tema tersimpan sebelum halaman dirender |
| `resources/views/partials/theme-toggle.blade.php` | Tombol pergantian mode terang/gelap |
| `resources/js/app.js` | Menu mobile dan penyimpanan preferensi tema |
| `database/migrations/` | Skema tabel |
| `database/seeders/` | Data awal admin, pengajar, siswa, materi, kuis, soal, opsi, hasil |
| `tests/Feature/` | Pengujian alur kuis, autentikasi, registrasi peran, dan tema |
| `docs/` | Analisis kebutuhan, diagram sistem, dan dokumentasi ini |

### 3.4 Tahapan Pengembangan

| Tahap | Aktivitas | Output |
|---|---|---|
| Setup | Instalasi Laravel 13, Boost, konfigurasi `.env` MySQL/MariaDB | Project siap jalan |
| Data | Migrasi 9 tabel domain + scaffold, seeder konten | Skema dan data awal |
| Fitur Publik | Beranda, katalog & detail materi, katalog & detail kuis | Modul browsing |
| Fitur Kuis | Play, timer, feedback, submit JSON, penilaian | Modul kuis interaktif |
| Fitur Hasil | Halaman hasil & pembahasan, peringkat | Modul evaluasi |
| UI/UX | Layout responsif Tailwind, kartu kuis, palet soal, form login/register, tema terang/gelap | Tampilan modern |
| Peran | Guard admin/pengajar/siswa, middleware `role`, dashboard, CRUD pengajar | Area peran dapat dipakai |
| Registrasi | Register siswa/pengajar, pembuatan admin oleh admin, auto-login | Akun baru siap dipakai |
| Pengujian | Pest feature test untuk alur kuis, autentikasi, registrasi, dan tema | 50 test lulus |
| Dokumentasi | Analisis, diagram, rancangan, laporan akhir | 3 dokumen di `docs/` |

---

## 4. Implementasi Aplikasi

### 4.1 Konfigurasi Implementasi
- `.env` memakai `APP_NAME="Portal Edukasi"`, `APP_URL=http://portal-edukasi1.test`, dan koneksi `DB_CONNECTION=mariadb`, `DB_DATABASE=Edu_quiz`, `DB_USERNAME=portal_quiz`.
- Migrasi dijalankan pada database MySQL/MariaDB dengan `php artisan migrate --force`; seluruh baris dari SQLite lama disalin ke database baru.
- Asset frontend dibangun dengan `npm run build`.
- Tidak ada konfigurasi storage publik karena tidak ada upload file.

### 4.2 Implementasi Fitur

| Modul | Implementasi | File Utama |
|---|---|---|
| Beranda | Statistik, kuis populer, materi terbaru, peringkat 5 | `HomeController`, `resources/views/home.blade.php` |
| Materi | Filter kategori, detail, kuis terkait | `MateriController`, `resources/views/materi/` |
| Kuis |Filter kategori/tingkat/q, detail, kuis terkait, peringkat 3 | `KuisController`, `resources/views/kuis/` |
| Pengerjaan Kuis | Timer session, soal JSON, palet, feedback, auto-submit | `resources/views/kuis/play.blade.php` |
| Penilaian | Validasi, skor per soal, nilai 0–100, simpan hasil & jawaban | `KuisController@submit` |
| Hasil | Tampilan nilai, benar/salah, pembahasan | `KuisController@hasil`, `resources/views/kuis/hasil.blade.php` |
| Peringkat | Filter kuis, urut nilai & waktu, limit 50 | `PeringkatController`, `resources/views/peringkat/index.blade.php` |

### 4.3 Implementasi Data Awal
Seeder `DatabaseSeeder` membuat secara idempotent (`firstOrCreate`): 1 admin, 3 pengajar, 2 siswa, 7 materi, 8 kuis, 40 soal, 160 opsi jawaban, dan 6 hasil contoh. Database saat ini berisi 7 hasil setelah satu kuis dijalankan dari aplikasi. Kategori yang tersedia: Matematika, IPA, Bahasa Indonesia, Sejarah, Geografi, dan Informatika.

### 4.4 Build dan Deployment
Perintah penting untuk lingkungan lokal:

```bash
composer install
npm install
npm run build
php artisan key:generate
# Pastikan MySQL/XAMPP berjalan, buat database `Edu_quiz` dan user `portal_quiz`, lalu isi kredensial di .env
php artisan migrate --force
php artisan db:seed --force
php artisan test --compact
```

Catatan untuk produksi:
- Set `APP_ENV=production`, `APP_DEBUG=false`, dan `APP_URL` sesuai domain.
- Untuk MySQL Server (bukan MariaDB), ubah `DB_CONNECTION=mysql`; untuk PostgreSQL ubah koneksi dan kredensial lalu jalankan ulang migrasi/seed.
- Pastikan session dan queue dikonfigurasi sesuai server produksi.
- Tambahkan validasi server-side untuk deadline dan sembunyikan kunci jawaban sebelum dipakai secara publik.

---

## 5. Pengujian

### 5.1 Rencana Pengujian
Pengujian dilakukan dengan kombinasi:
- **Automated testing:** Pest feature test untuk beranda, filter, play, submit, validasi, hasil, materi, peringkat, login, registrasi per peran, dan keberadaan tombol tema.
- **Manual functional testing:** cek alur Guest mengerjakan kuis sampai peringkat.
- **UI testing:** cek responsivitas halaman dan tidak ada error konsol browser.
- **Data testing:** cek jumlah benar/salah, nilai, dan tersimpannya pembahasan.

### 5.2 Test Case

| ID | Skenario | Langkah Uji | Hasil Diharapkan | Status |
|---|---|---|---|---|
| TC-01 | Buka beranda | Akses `/` | Judul portal dan daftar kuis tampil | Lulus |
| TC-02 | Filter kuis | Akses `?kategori=IPA` | Hanya kuis IPA tampil | Lulus |
| TC-03 | Halaman play | Buka route `kuis.play` sebagai siswa | Soal dan teks sisa waktu tampil | Lulus |
| TC-04 | Submit benar/salah | Kirim 1 jawaban benar, 1 salah | Nilai 50, benar 1, salah 1, 2 jawaban tersimpan | Lulus |
| TC-05 | Tamu mengerjakan kuis | Buka `kuis.play` tanpa login | Alih ke `/login/siswa`, intended URL tersimpan | Lulus |
| TC-06 | Hasil kuis lain | Buka hasil dengan kuis berbeda | 404 | Lulus |
| TC-07 | Materi & peringkat | Akses route materi dan peringkat | Halaman terbuka | Lulus |
| TC-08 | Hasil siswa lain | Buka hasil milik siswa lain | 404 | Lulus |
| TC-08 | Pembahasan hasil | Buka redirect setelah submit | Teks pembahasan tampil | Lulus |
| TC-09 | Login per peran | Login sebagai admin/pengajar/siswa | Redirect ke dashboard masing-masing | Lulus |
| TC-10 | Kredensial salah | POST login dengan password salah | Error validasi `email`, sesi tidak aktif | Lulus |
| TC-11 | Akses lintas peran | Siswa buka `/admin` dan `/pengajar` | Redirect ke form login peran terkait | Lulus |
| TC-12 | Logout | POST logout peran | Kembali ke beranda, dashboard terproteksi | Lulus |
| TC-13 | Automated suite | Jalankan `php artisan test --compact` | 50 test, 155 assertions lulus | Lulus |
| TC-14 | Register siswa/pengajar | POST `/register/siswa` atau `/register/pengajar` | Akun dibuat, auto-login, redirect dashboard peran | Lulus |
| TC-15 | Validasi register | Email duplikat & konfirmasi password beda | Error `email`/`password`, akun tidak dibuat | Lulus |
| TC-16 | Register admin | Tamu POST `/register/admin`; lalu admin POST | Tamu dialihkan ke login; admin pembuat tetap login | Lulus |
| TC-17 | Tombol tema | Klik toggle di beranda/login/register dan refresh | Kelas `.dark` dan `localStorage.portal-theme` tersimpan | Lulus |

### 5.3 Hasil Pengujian
- Pengujian otomatis terakhir: **50 lulus, 155 assertions**.
- Alur submit terbukti menyimpan `HasilKuis` dan `JawabanSiswa` dengan nilai yang dihitung sesuai bobot.
- Halaman hasil menolak hasil yang tidak cocok dengan kuis.
- Login, redirect, proteksi lintas peran, logout, registrasi siswa/pengajar, dan pembuatan admin terbukti bekerja.
- Tombol tema tersedia di beranda dan halaman auth; preferensi disimpan sebelum render pertama.
- Seluruh halaman utama area peran terbuka tanpa error saat diakses dengan peran yang sesuai.

### 5.4 Temuan dan Tindak Lanjut
| Temuan | Dampak | Tindak Lanjut |
|---|---|---|
| Kunci jawaban ikut terkirim ke browser | Peserta dapat melihat jawaban sebelum submit | Kirim feedback dari server setelah submit. |
| Timer berbasis session + client | Dapat dimanipulasi | Simpan waktu mulai di DB dan validasi di server. |
| Akun demo diketahui publik | Dapat disalahgunakan di produksi | Hapus akun demo dan ganti password saat deployment. |
| Foreign key belum constrain | Integritas data bergantung aplikasi | Tambahkan constraint pada migrasi baru. |

---

## 6. Aplikasi Final

### 6.1 Deskripsi Aplikasi Final
Aplikasi final Portal Edukasi adalah web pembelajaran berbasis Laravel yang menyajikan materi ringkas dan kuis interaktif dengan timer, pembahasan instan, pencatatan hasil, serta peringkat peserta.

### 6.2 Fitur Final

| Modul | Fitur Final |
|---|---|
| Publik | Beranda dengan statistik, kuis populer, materi terbaru, dan peringkat singkat |
| Materi | Katalog dengan filter kategori, detail materi, kuis terkait |
| Kuis | Katalog dengan pencarian/filter, detail kuis, peringkat singkat, kuis terkait |
| Pengerjaan | Timer hitung mundur, navigasi soal, palet jawaban, feedback pembahasan, auto-submit |
| Hasil | Nilai 0–100, jumlah benar/salah, pembahasan tiap soal |
| Peringkat | Peringkat global dan filter per kuis |
| Admin | Dashboard statistik, daftar seluruh kuis, dan hasil peserta |
| Pengajar | Dashboard, kelola materi/kuis/soal, dan koreksi esai |
| Siswa | Dashboard, materi, kuis dengan nama otomatis, dan riwayat nilai |
| Akun | Login/logout admin, pengajar, siswa; register siswa/pengajar; tambah admin oleh admin; guard siswa mengisi nama peserta otomatis |
| UI/UX | Layout responsif Tailwind CSS v4 dengan kartu, palet kuis modern, palet warna biru-ungu, dan mode terang/gelap |

### 6.3 Hak Akses Final

| Aktor | Hak Akses |
|---|---|
| Guest | Semua fitur publik + register `/register/siswa` atau `/register/pengajar` + mengikuti kuis dengan nama manual |
| Siswa | Semua Guest + login `/login/siswa`, nama terisi otomatis, dashboard, materi, kuis, dan riwayat nilai |
| Pengajar | Daftar `/register/pengajar`, login `/login/pengajar`, dashboard, kelola materi/kuis/soal miliknya, dan koreksi esai |
| Admin | Login `/login/admin`, dashboard statistik, seluruh kuis, seluruh hasil peserta, dan tambah admin di `/register/admin` |

### 6.4 Checklist Rilis
- [x] Migrasi dan seeder berjalan.
- [x] Halaman beranda, materi, kuis, hasil, dan peringkat responsif.
- [x] Alur kuis dengan timer, feedback, submit, dan penilaian berfungsi.
- [x] Pengujian otomatis utama lulus (50 test, 155 assertions).
- [x] Login, logout, registrasi, dan proteksi area admin/pengajar/siswa berfungsi.
- [x] Mode terang/gelap tersedia dan preferensinya tersimpan.
- [x] Dokumen analisis, diagram, dan rancangan tersedia.
- [ ] Validasi deadline dan kunci jawaban dipindahkan ke server.
- [ ] Akun demo diganti sebelum produksi.
- [ ] Foreign key database dikonfigurasi dengan constraint.
- [ ] Backup dan konfigurasi produksi diverifikasi.

### 6.5 Batasan Aplikasi Final
- Koreksi esai tersedia secara manual, belum otomatis.
- Riwayat hasil per siswa tersedia di area siswa, tetapi belum terpisah dari peringkat global.
- Belum ada notifikasi atau sertifikat penyelesaian kuis.
- Belum ada deployment produksi resmi.

---

## 7. Laporan Akhir

### 7.1 Kesimpulan
Pengembangan Portal Edukasi telah menghasilkan aplikasi web pembelajaran berbasis Laravel dengan fokus kuis interaktif dan akses per peran. Rancangan sistem, implementasi, diagram, dan pengujian menunjukkan bahwa alur utama—melihat materi, memilih kuis, mengerjakan dengan timer, mendapat pembahasan, menyimpan nilai, melihat peringkat, serta masuk ke area admin/pengajar/siswa—dapat berjalan dengan baik.

### 7.2 Hasil yang Dicapai
- Dokumen analisis kebutuhan dan sepuluh diagram sistem tersedia di `docs/`.
- Aplikasi memiliki struktur MVC Laravel yang jelas dengan 9 tabel domain.
- Seeder menyediakan 8 kuis, 40 soal, 160 opsi, 7 materi, dan 6 hasil contoh; database saat ini berisi 7 hasil.
- UI responsif dengan feedback belajar langsung pada tiap soal.
- Pengujian otomatis terakhir lulus 50 test dengan 155 assertions.

### 7.3 Kendala
- Timer dan kunci jawaban masih bergantung pada sisi klien.
- Foreign key belum berupa constraint database.
- Akun demo masih digunakan sehingga perlu diganti sebelum produksi.
- Kredensial database lokal di `.env` perlu diganti dengan kredensial/secret produksi.

### 7.4 Saran Pengembangan
1. **Keamanan:** validasi deadline di server dan kirim pembahasan setelah submit.
2. **Integritas data:** tambahkan `constrained()` pada foreign key.
3. **Peran:** tambahkan policy/checker terpusat untuk operasi lintas pengajar dan audit login.
4. **Pembelajaran:** kembangkan progres belajar dan koreksi esai otomatis.
5. **Operasional:** siapkan backup, logging, monitoring, dan deployment produksi.

### 7.5 Penutup
Dokumen ini merangkum proses dari rancangan sistem hingga laporan akhir Portal Edukasi. Dengan perbaikan pada keamanan kuis, integritas data, dan penggantian akun demo, aplikasi dapat dikembangkan menjadi portal pembelajaran berbasis kuis yang siap digunakan secara publik.
