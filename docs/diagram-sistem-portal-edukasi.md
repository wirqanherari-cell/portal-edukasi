# Diagram Sistem Portal Edukasi

Dokumen ini berisi kode diagram Mermaid untuk sistem Portal Edukasi berbasis kuis. Diagram disusun berdasarkan implementasi aktual di `routes/web.php`, `app/Http/Controllers`, `app/Models`, dan `database/migrations`. Pembaruan 24 November 2026 menambahkan alur autentikasi peran (`admin`, `pengajar`, `siswa`) beserta middleware dan dashboardnya.

## 1. ERD (Notasi Chen)

```mermaid
flowchart LR
    %% Entitas
    A[ADMIN]
    P[PENGAJAR]
    S[SISWA]
    M[MATERI]
    K[KUIS]
    Q[SOAL]
    O[OPSI_JAWABAN]
    H[HASIL_KUIS]
    J[JAWABAN_SISWA]

    %% Relasi
    R1{membuat}
    R2{membuat}
    R3{memiliki}
    R4{memiliki}
    R5{mengerjakan}
    R6{memiliki}
    R7{menjawab}
    R8{ditanyakan}
    R9{dipilih dari}

    %% Atribut ADMIN
    A_id([id_admin PK])
    A_nama([nama])
    A_email([email])
    A_pass([password])
    A_ca([created_at])
    A_ua([updated_at])

    A --- A_id
    A --- A_nama
    A --- A_email
    A --- A_pass
    A --- A_ca
    A --- A_ua

    %% Atribut PENGAJAR
    P_id([id_pengajar PK])
    P_nama([nama])
    P_email([email])
    P_pass([password])
    P_ca([created_at])
    P_ua([updated_at])

    P --- P_id
    P --- P_nama
    P --- P_email
    P --- P_pass
    P --- P_ca
    P --- P_ua

    %% Atribut SISWA
    S_id([id_siswa PK])
    S_nama([nama])
    S_email([email])
    S_pass([password])
    S_ca([created_at])
    S_ua([updated_at])

    S --- S_id
    S --- S_nama
    S --- S_email
    S --- S_pass
    S --- S_ca
    S --- S_ua

    %% Atribut MATERI
    M_id([id_materi PK])
    M_pid([id_pengajar FK])
    M_judul([judul])
    M_desc([deskripsi])
    M_kat([kategori])
    M_isi([isi])
    M_dur([durasi_baca])
    M_icon([icon])
    M_ca([created_at])
    M_ua([updated_at])

    M --- M_id
    M --- M_pid
    M --- M_judul
    M --- M_desc
    M --- M_kat
    M --- M_isi
    M --- M_dur
    M --- M_icon
    M --- M_ca
    M --- M_ua

    %% Atribut KUIS
    K_id([id_kuis PK])
    K_pid([id_pengajar FK])
    K_judul([judul_kuis])
    K_desc([deskripsi])
    K_kat([kategori])
    K_tingkat([tingkat])
    K_dur([durasi_menit])
    K_icon([icon])
    K_ca([created_at])
    K_ua([updated_at])

    K --- K_id
    K --- K_pid
    K --- K_judul
    K --- K_desc
    K --- K_kat
    K --- K_tingkat
    K --- K_dur
    K --- K_icon
    K --- K_ca
    K --- K_ua

    %% Atribut SOAL
    Q_id([id_soal PK])
    Q_kid([id_kuis FK])
    Q_pertanyaan([pertanyaan])
    Q_jenis([jenis_soal])
    Q_bobot([bobot_nilai])
    Q_penjelasan([penjelasan])
    Q_urutan([urutan])
    Q_ca([created_at])
    Q_ua([updated_at])

    Q --- Q_id
    Q --- Q_kid
    Q --- Q_pertanyaan
    Q --- Q_jenis
    Q --- Q_bobot
    Q --- Q_penjelasan
    Q --- Q_urutan
    Q --- Q_ca
    Q --- Q_ua

    %% Atribut OPSI_JAWABAN
    O_id([id_opsi PK])
    O_qid([id_soal FK])
    O_teks([teks_opsi])
    O_benar([is_benar])
    O_ca([created_at])
    O_ua([updated_at])

    O --- O_id
    O --- O_qid
    O --- O_teks
    O --- O_benar
    O --- O_ca
    O --- O_ua

    %% Atribut HASIL_KUIS
    H_id([id_hasil PK])
    H_sid([id_siswa FK])
    H_kid([id_kuis FK])
    H_nama([nama_peserta])
    H_nilai([total_nilai])
    H_benar([benar_count])
    H_salah([salah_count])
    H_status([status])
    H_selesai([selesai_at])
    H_ca([created_at])
    H_ua([updated_at])

    H --- H_id
    H --- H_sid
    H --- H_kid
    H --- H_nama
    H --- H_nilai
    H --- H_benar
    H --- H_salah
    H --- H_status
    H --- H_selesai
    H --- H_ca
    H --- H_ua

    %% Atribut JAWABAN_SISWA
    J_id([id_jawaban PK])
    J_hid([id_hasil FK])
    J_sid([id_siswa FK])
    J_qid([id_soal FK])
    J_oid([id_opsi FK])
    J_open([jawaban_open])
    J_benar([is_benar])
    J_skor([skor_didapat])
    J_catatan([catatan_pengajar])
    J_ca([created_at])
    J_ua([updated_at])

    J --- J_id
    J --- J_hid
    J --- J_sid
    J --- J_qid
    J --- J_oid
    J --- J_open
    J --- J_benar
    J --- J_skor
    J --- J_catatan
    J --- J_ca
    J --- J_ua

    %% Kardinalitas
    P -- "0..1" --- R1
    R1 -- "N" --- M

    P -- "0..1" --- R2
    R2 -- "N" --- K

    K -- "1" --- R3
    R3 -- "N" --- Q

    Q -- "1" --- R4
    R4 -- "N" --- O

    S -- "0..1" --- R5
    R5 -- "0..N" --- H

    H -- "1" --- R6
    R6 -- "N" --- J

    S -- "0..1" --- R7
    R7 -- "0..N" --- J

    Q -- "1" --- R8
    R8 -- "0..N" --- J

    O -- "1" --- R9
    R9 -- "0..N" --- J
```

**Keterangan:**
- **Persegi panjang** = entitas (`ADMIN`, `PENGAJAR`, `SISWA`, `MATERI`, `KUIS`, `SOAL`, `OPSI_JAWABAN`, `HASIL_KUIS`, `JAWABAN_SISWA`).
- **Belah ketupat** = relasi (`membuat`, `memiliki`, `mengerjakan`, `menjawab`, `ditanyakan`, `dipilih dari`).
- **Oval** = atribut; `PK` = primary key, `FK` = foreign key.
- Berbeda dengan project 02 yang menggabungkan User/Admin dalam satu tabel `users` + `role`, sistem ini memisahkan `admin`, `pengajar`, dan `siswa` menjadi tiga entitas dengan primary key masing-masing.
- `id_pengajar` pada `MATERI`/`KUIS`, `id_siswa` pada `HASIL_KUIS`/`JAWABAN_SISWA`, dan `id_opsi` pada `JAWABAN_SISWA` bersifat **nullable** pada skema (misalnya data lama), tetapi hasil kuis baru selalu memiliki `id_siswa` dari akun yang login.
- Foreign key pada ERD bersifat **logis** sesuai relasi Eloquent. Migrasi saat ini hanya membuat kolom `foreignId` dan index; belum menggunakan `->constrained()`, sehingga integritas relasi dijaga di level aplikasi.
- **Kardinalitas:** 1 PENGAJAR membuat banyak MATERI dan KUIS; 1 KUIS memiliki banyak SOAL; 1 SOAL memiliki banyak OPSI_JAWABAN; 1 HASIL_KUIS memiliki banyak JAWABAN_SISWA; 1 SISWA dapat memiliki banyak HASIL_KUIS dan JAWABAN_SISWA.

## 2. Use Case Diagram

```mermaid
flowchart LR
    Guest["👤 Guest / Peserta Tamu"]
    Siswa["👤 Siswa"]
    Pengajar["👤 Pengajar"]
    Admin["👤 Admin"]

    subgraph Sistem["Sistem Portal Edukasi"]
        UC1((Lihat beranda & statistik))
        UC2((Jelajahi & filter materi))
        UC3((Jelajahi & filter kuis))
        UC4((Ikuti kuis dengan timer))
        UC5((Kumpulkan jawaban & hitung nilai))
        UC6((Lihat hasil & pembahasan))
        UC7((Lihat peringkat))
        UC8((Login & dashboard per peran))
        UC9((Kelola materi))
        UC10((Kelola kuis, soal & opsi))
        UC11((Pantau kuis & hasil peserta))
        UC12((Daftar siswa/pengajar))
        UC13((Tambah admin))
        UC14((Ganti tema terang/gelap))
    end

    Guest --> UC1
    Guest --> UC2
    Guest --> UC3
    Guest --> UC4
    Guest --> UC5
    Guest --> UC6
    Guest --> UC7

    Siswa --> UC1
    Siswa --> UC2
    Siswa --> UC3
    Siswa --> UC4
    Siswa --> UC5
    Siswa --> UC6
    Siswa --> UC7
    Siswa --> UC8

    Pengajar --> UC1
    Pengajar --> UC2
    Pengajar --> UC3
    Pengajar --> UC8
    Pengajar --> UC9
    Pengajar --> UC10

    Admin --> UC1
    Admin --> UC2
    Admin --> UC3
    Admin --> UC7
    Admin --> UC8
    Admin --> UC11
    Admin --> UC13

    Guest --> UC12
    Guest --> UC14
    Siswa --> UC14
    Pengajar --> UC14
    Admin --> UC14

    UC4 -.->|include| UC5
    UC5 -.->|include| UC6
    UC8 -.->|mengisi nama otomatis| UC4
```

**Catatan:**
- UC4–UC7 (menjawab, mengumpulkan, melihat hasil) mensyaratkan login siswa; tamu diarahkan ke form `/login/siswa` dan setelah login kembali ke kuis yang dimaksud. Daftar/detail kuis (UC1) tetap publik.
- `nama_peserta` diisi otomatis dari `Auth::guard('siswa')->user()->nama`, bukan dari input form.
- UC8 telah terpasang: `GET/POST /login/{role}` dan `POST /logout/{role}` dengan validasi role pada `LoginController`.
- UC12 memakai `GET/POST /register/{role}` hanya untuk `siswa` dan `pengajar`. UC13 memakai `/register/admin` yang dilindungi middleware `role:admin`, sehingga tamu dialihkan ke form login admin.
- UC14 memakai `partials.theme-init` sebelum render, tombol `partials.theme-toggle`, dan `localStorage.portal-theme` untuk menyimpan pilihan.
- UC9–UC10 tersedia untuk pengajar pada `/pengajar/materi` dan `/pengajar/kuis`; UC11 tersedia untuk admin pada `/admin/kuis` dan `/admin/hasil`. Semua dilindungi middleware `role`.
- Relasi `include` pada UC4→UC5→UC6 menggambarkan alur: menjawab → mengumpulkan → melihat hasil.

### 2.1 Diagram Sekues: Login per Peran

```mermaid
sequenceDiagram
    actor U as Pengguna
    participant B as Browser
    participant L as LoginController
    participant A as Guard peran
    participant M as Middleware role
    participant D as Dashboard peran

    U->>B: Buka /login/{role}
    B->>L: GET login.form
    L-->>B: Form login + pilihan peran
    U->>B: Isi email & password
    B->>L: POST login.attempt + CSRF
    L->>L: Validasi email & password
    L->>A: attempt(credentials)
    alt Kredensial cocok
        A-->>L: Authenticated
        L->>B: regenerate session + redirect intended
        B->>M: GET /{peran}
        M->>A: cek guard peran
        A-->>M: valid
        M->>D: lanjutkan request
        D-->>B: Halaman dashboard
    else Kredensial salah
        A-->>L: gagal
        L-->>B: redirect + error "Email atau password salah"
    end
```

### 2.2 Diagram Sekues: Registrasi dan Tema

```mermaid
sequenceDiagram
    actor U as Pendaftar
    participant B as Browser
    participant R as RegisterController
    participant V as RegisterRequest
    participant DB as Tabel peran
    participant G as Guard peran

    U->>B: Buka /register/{role}
    B->>R: GET register.form
    R-->>B: Form register + tombol tema
    U->>B: Isi nama, email, password, konfirmasi
    B->>R: POST register.attempt + CSRF
    R->>V: Validasi unik email & password confirmed
    alt Valid
        V-->>R: Data valid
        R->>DB: create(nama, email, password hash)
        DB-->>R: Akun tersimpan
        R->>G: login(akun baru) untuk peran publik
        R-->>B: regenerate session + redirect dashboard
    else Tidak valid
        V-->>R: Error validasi
        R-->>B: redirect back + pesan error pertama
    end
```

```mermaid
sequenceDiagram
    actor U as Pengguna
    participant B as Browser
    participant S as Inline script + app.js
    participant L as localStorage

    B->>S: Sebelum paint, baca portal-theme
    S->>L: getItem('portal-theme')
    L-->>S: dark / light / null
    S->>B: Tambah/hapus kelas .dark pada <html>
    U->>B: Klik tombol tema
    B->>S: Toggle .dark
    S->>L: setItem('portal-theme', tema baru)
    S-->>B: Ikon, aria-label, dan colorScheme diperbarui
```

## 3. Activity Diagram

### 3.1 Aktivitas Peserta: Menjelajahi Materi dan Mengikuti Kuis

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka beranda / katalog]
    B --> C[Tampilkan statistik, daftar kuis & materi]
    C --> D{Cari/filter kuis?}
    D -->|Ya| E[Masukkan kata kunci / pilih kategori & tingkat]
    E --> F[Sistem memvalidasi & memfilter kuis]
    F --> C
    D -->|Tidak| G{Pilih kuis?}
    G -->|Tidak| Z([Selesai])
    G -->|Ya| H[Buka detail kuis & klik Mulai]
    H --> I{Kuis memiliki soal?}
    I -->|Tidak| J[Tampilkan error & kembali ke detail kuis]
    J --> C
    I -->|Ya| K[Buat/ambil session waktu mulai]
    K --> L[Tampilkan timer, soal, opsi, palet & nama peserta]
    L --> M[Pilih/ubah jawaban]
    M --> N[Tampilkan umpan balik & pembahasan tiap soal]
    N --> O{Waktu habis atau klik Kumpulkan?}
    O -->|Kumpulkan| P{Nama terisi?}
    P -->|Tidak| Q[Tampilkan error nama wajib]
    Q --> L
    P -->|Ya| R{Ada soal belum dijawab?}
    R -->|Ya| S[Konfirmasi pengguna]
    S -->|Batal| L
    S -->|Lanjut| T[POST submit jawaban]
    R -->|Tidak| T
    O -->|Waktu habis| T
    T --> U[Validasi nama & answers di server]
    U -->|Gagal| V[Tampilkan pesan error]
    V --> L
    U -->|Berhasil| W[Hitung skor per soal & nilai akhir]
    W --> X[Simpan hasil_kuis + jawaban_siswa]
    X --> Y[Hapus session mulai & redirect ke halaman hasil]
    Y --> AA[Tampilkan nilai, benar/salah & pembahasan]
    AA --> AB{Lihat peringkat?}
    AB -->|Ya| AC[Buka halaman peringkat]
    AC --> Z
    AB -->|Tidak| Z
```

### 3.2 Aktivitas Pengajar/Admin: Kelola Materi dan Kuis

```mermaid
flowchart TD
    A([Mulai]) --> B[Login sebagai pengajar/admin]
    B --> C[Buka dashboard kelola konten]
    C --> D[Tampilkan statistik, daftar materi & kuis]
    D --> E{Pilih aksi}
    E -->|Tambah/Edit Materi| F[Isi form materi]
    F --> G{Data valid?}
    G -->|Tidak| H[Tampilkan error validasi]
    H --> F
    G -->|Ya| I[Simpan/update materi]
    I --> J[Tampilkan notifikasi sukses]
    J --> D

    E -->|Tambah/Edit Kuis & Soal| K[Isi kuis, soal & opsi jawaban]
    K --> L{Data valid?}
    L -->|Tidak| M[Tampilkan error validasi]
    M --> K
    L -->|Ya| N[Simpan/update kuis, soal & opsi]
    N --> J

    E -->|Hapus| O[Pilih data & konfirmasi]
    O -->|Batal| D
    O -->|Ya| P[Hapus data terkait]
    P --> J

    E -->|Selesai| Z([Selesai])
```

> Alur 3.2 sudah dapat diuji dari browser: pengajar login di `/login/pengajar` lalu mengelola materi dan kuis di `/pengajar`; admin login di `/login/admin` lalu memantau kuis dan hasil di `/admin`. Akses ditolak dan diarahkan ke form login jika guard peran tidak cocok.

## 4. Class Diagram

```mermaid
classDiagram
    class Admin {
        +bigint id_admin
        +string nama
        +string email
        +string password
        +datetime created_at
        +datetime updated_at
    }

    class Pengajar {
        +bigint id_pengajar
        +string nama
        +string email
        +string password
        +datetime created_at
        +datetime updated_at
        +materi() HasMany~Materi~
        +kuis() HasMany~Kuis~
    }

    class Siswa {
        +bigint id_siswa
        +string nama
        +string email
        +string password
        +datetime created_at
        +datetime updated_at
        +jawaban() HasMany~JawabanSiswa~
        +hasilKuis() HasMany~HasilKuis~
    }

    class Materi {
        +bigint id_materi
        +bigint id_pengajar
        +string judul
        +text deskripsi
        +string kategori
        +longtext isi
        +int durasi_baca
        +string icon
        +datetime created_at
        +datetime updated_at
        +pengajar() BelongsTo~Pengajar~
    }

    class Kuis {
        +bigint id_kuis
        +bigint id_pengajar
        +string judul_kuis
        +text deskripsi
        +string kategori
        +string tingkat
        +int durasi_menit
        +string icon
        +datetime created_at
        +datetime updated_at
        +pengajar() BelongsTo~Pengajar~
        +soal() HasMany~Soal~
        +hasilKuis() HasMany~HasilKuis~
        +totalBobot() float
        +infoKategori() array
    }

    class Soal {
        +bigint id_soal
        +bigint id_kuis
        +text pertanyaan
        +string jenis_soal
        +decimal bobot_nilai
        +text penjelasan
        +int urutan
        +datetime created_at
        +datetime updated_at
        +kuis() BelongsTo~Kuis~
        +opsiJawaban() HasMany~OpsiJawaban~
        +jawabanSiswa() HasMany~JawabanSiswa~
        +isPg() bool
    }

    class OpsiJawaban {
        +bigint id_opsi
        +bigint id_soal
        +text teks_opsi
        +bool is_benar
        +datetime created_at
        +datetime updated_at
        +soal() BelongsTo~Soal~
    }

    class HasilKuis {
        +bigint id_hasil
        +bigint id_siswa
        +bigint id_kuis
        +string nama_peserta
        +decimal total_nilai
        +int benar_count
        +int salah_count
        +string status
        +datetime selesai_at
        +datetime created_at
        +datetime updated_at
        +siswa() BelongsTo~Siswa~
        +kuis() BelongsTo~Kuis~
        +jawaban() HasMany~JawabanSiswa~
        +batasWaktu() Carbon
        +sisaDetik() int
    }

    class JawabanSiswa {
        +bigint id_jawaban
        +bigint id_hasil
        +bigint id_siswa
        +bigint id_soal
        +bigint id_opsi
        +text jawaban_open
        +bool is_benar
        +decimal skor_didapat
        +text catatan_pengajar
        +datetime created_at
        +datetime updated_at
        +hasil() BelongsTo~HasilKuis~
        +siswa() BelongsTo~Siswa~
        +soal() BelongsTo~Soal~
        +opsi() BelongsTo~OpsiJawaban~
        +sudahDikoreksi() bool
    }

    class HomeController {
        +index() View
    }

    class KuisController {
        +index(Request) View
        +show(Kuis) View
        +play(Kuis) RedirectResponse_View
        +submit(Kuis, Request) JsonResponse
        +hasil(Kuis, HasilKuis) View
    }

    class MateriController {
        +index(Request) View
        +show(Materi) View
    }

    class PeringkatController {
        +index(Request) View
    }

    Pengajar "0..1" --> "0..*" Materi : membuat
    Pengajar "0..1" --> "0..*" Kuis : membuat
    Kuis "1" --> "0..*" Soal : memiliki
    Soal "1" --> "0..*" OpsiJawaban : memiliki
    Siswa "0..1" --> "0..*" HasilKuis : mengerjakan
    Kuis "1" --> "0..*" HasilKuis : mencatat
    HasilKuis "1" --> "0..*" JawabanSiswa : memiliki
    Siswa "0..1" --> "0..*" JawabanSiswa : menjawab
    Soal "1" --> "0..*" JawabanSiswa : ditanyakan
    OpsiJawaban "1" --> "0..*" JawabanSiswa : dipilih

    HomeController ..> Kuis : membaca statistik
    HomeController ..> Soal : membaca statistik
    HomeController ..> Materi : membaca statistik
    HomeController ..> HasilKuis : membaca peringkat
    KuisController ..> Kuis : mengelola alur kuis
    KuisController ..> HasilKuis : menyimpan hasil
    KuisController ..> JawabanSiswa : menyimpan jawaban
    MateriController ..> Materi : menampilkan materi
    MateriController ..> Kuis : mencari kuis terkait
    PeringkatController ..> HasilKuis : menyusun peringkat
    PeringkatController ..> Kuis : filter peringkat
```

## 5. DFD Level 0

```mermaid
flowchart LR
    Guest["Entitas Eksternal\nGuest / Peserta Tamu"]
    Siswa["Entitas Eksternal\nSiswa"]
    Pengajar["Entitas Eksternal\nPengajar"]
    Admin["Entitas Eksternal\nAdmin"]

    P1["1.0\nJelajahi\nMateri"]
    P2["2.0\nJelajahi & Filter\nKuis"]
    P3["3.0\nKerjakan Kuis &\nHitung Nilai"]
    P4["4.0\nLihat Hasil &\nPeringkat"]
    P5["5.0\nKelola Konten &\nAkun"]

    D1[("D1 Materi")]
    D2[("D2 Kuis")]
    D3[("D3 Soal & Opsi Jawaban")]
    D4[("D4 Hasil Kuis & Jawaban Siswa")]
    D5[("D5 Admin/Pengajar/Siswa")]

    Guest -->|kategori / pilih materi| P1
    Siswa -->|kategori / pilih materi| P1
    P1 -->|daftar & detail materi| Guest
    P1 -->|daftar & detail materi + kuis terkait| Siswa
    P1 <-->|data materi| D1
    P1 -->|baca daftar kuis terkait| D2

    Guest -->|kategori, tingkat, kata kunci| P2
    Siswa -->|kategori, tingkat, kata kunci| P2
    P2 -->|daftar & detail kuis| Guest
    P2 -->|daftar & detail kuis| Siswa
    P2 <-->|data kuis| D2
    P2 -->|hitung jumlah soal| D3

    Guest -->|nama peserta & jawaban| P3
    Siswa -->|nama dari guard siswa & jawaban| P3
    P3 -->|timer, soal & umpan balik| Guest
    P3 -->|timer, soal & umpan balik| Siswa
    P3 -->|baca soal & kunci opsi| D3
    P3 -->|simpan hasil & jawaban| D4
    P3 -->|id hasil| P4

    P4 -->|nilai, pembahasan & peringkat| Guest
    P4 -->|nilai, pembahasan & peringkat| Siswa
    P4 -->|baca hasil & jawaban| D4
    P4 -->|baca daftar kuis untuk filter| D2

    Pengajar -->|data materi, kuis & soal| P5
    Admin -->|data konten & akun| P5
    P5 -->|status/notifikasi CRUD| Pengajar
    P5 -->|status/notifikasi CRUD| Admin
    P5 <-->|data materi| D1
    P5 <-->|data kuis| D2
    P5 <-->|data soal & opsi| D3
    P5 <-->|data akun| D5
```

## 6. Diagram Konteks

```mermaid
flowchart LR
    Guest["Entitas Eksternal\nGuest / Pengunjung"]
    Siswa["Entitas Eksternal\nSiswa Terdaftar"]
    Pengajar["Entitas Eksternal\nPengajar"]
    Admin["Entitas Eksternal\nAdmin"]

    System(("0\nSistem\nPortal Edukasi"))

    Guest -->|lihat materi/kuis, daftar, ikut kuis, kirim jawaban, lihat hasil & peringkat, ganti tema| System
    System -->|beranda, katalog, form register, timer, soal, nilai, pembahasan & tema| Guest

    Siswa -->|login opsional, lihat materi/kuis, kerjakan kuis dengan nama otomatis, cek riwayat, ganti tema| System
    System -->|katalog kuis, hasil, pembahasan, peringkat & dashboard siswa| Siswa

    Pengajar -->|daftar/login, kelola materi/kuis/soal & koreksi esai, ganti tema| System
    System -->|dashboard pengajar & status pengelolaan konten| Pengajar

    Admin -->|login, pantau pengajar/siswa/kuis & hasil peserta, tambah admin, ganti tema| System
    System -->|dashboard admin & laporan seluruh aktivitas| Admin
```

**Catatan cakupan:**
- Sistem mencakup aplikasi web Laravel Portal Edukasi dengan fokus pembelajaran berbasis kuis: materi, kuis, soal, opsi jawaban, hasil, dan peringkat.
- Penyimpanan data menggunakan MySQL/MariaDB lokal (database `Edu_quiz`, driver `mariadb`). Untuk MySQL Server, ubah `DB_CONNECTION=mysql` di `.env`.
- Session Laravel menyimpan waktu mulai kuis (`kuis.mulai.{id_siswa}.{id_kuis}`), status login per guard, dan intended URL saat tamu diarahkan ke login siswa.
- Upload file pendukung materi tersedia pada form pengajar dan disimpan di disk `public`.
- Area admin, pengajar, dan siswa diekspos melalui route publik yang dilindungi guard session per peran.
