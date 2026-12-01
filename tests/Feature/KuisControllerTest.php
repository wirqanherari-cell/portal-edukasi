<?php

use App\Models\HasilKuis;
use App\Models\Kuis;
use App\Models\Pengajar;
use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function kuisDenganDuaSoal(array $atribut = []): Kuis
{
    $pengajar = Pengajar::create([
        'nama' => 'Pengajar Uji',
        'email' => fake()->unique()->safeEmail(),
        'password' => 'password',
    ]);

    $kuis = Kuis::create(array_merge([
        'id_pengajar' => $pengajar->id_pengajar,
        'judul_kuis' => 'Kuis Uji Coba',
        'deskripsi' => 'Deskripsi kuis uji coba.',
        'kategori' => 'Matematika',
        'tingkat' => 'Dasar',
        'durasi_menit' => 10,
        'icon' => '🧮',
    ], $atribut));

    $pertama = $kuis->soal()->create([
        'pertanyaan' => 'Berapa hasil 2 + 2?',
        'jenis_soal' => 'PG',
        'bobot_nilai' => 10,
        'penjelasan' => 'Dua ditambah dua sama dengan empat.',
        'urutan' => 1,
    ]);

    $pertama->opsiJawaban()->create(['teks_opsi' => '4', 'is_benar' => true]);
    $pertama->opsiJawaban()->create(['teks_opsi' => '5', 'is_benar' => false]);

    $kedua = $kuis->soal()->create([
        'pertanyaan' => 'Berapa hasil 3 × 3?',
        'jenis_soal' => 'PG',
        'bobot_nilai' => 10,
        'penjelasan' => 'Tiga kali tiga sama dengan sembilan.',
        'urutan' => 2,
    ]);

    $kedua->opsiJawaban()->create(['teks_opsi' => '8', 'is_benar' => false]);
    $kedua->opsiJawaban()->create(['teks_opsi' => '9', 'is_benar' => true]);

    return $kuis->load('soal.opsiJawaban');
}

function siswaPengujiKuis(): Siswa
{
    return Siswa::create([
        'nama' => 'Siswa Peserta Kuis',
        'email' => fake()->unique()->safeEmail(),
        'password' => 'password',
    ]);
}

test('halaman utama menampilkan judul portal dan daftar kuis', function () {
    $kuis = kuisDenganDuaSoal();

    $this->get('/')
        ->assertOk()
        ->assertSee('Belajar jadi')
        ->assertSee($kuis->judul_kuis);
});

test('halaman kuis hanya menampilkan kuis pada kategori yang dipilih', function () {
    $kuisMatematika = kuisDenganDuaSoal();
    $kuisIpa = kuisDenganDuaSoal([
        'judul_kuis' => 'Kuis IPA Uji',
        'kategori' => 'IPA',
    ]);

    $this->get(route('kuis.index', ['kategori' => 'IPA']))
        ->assertOk()
        ->assertSee($kuisIpa->judul_kuis)
        ->assertDontSee($kuisMatematika->judul_kuis);
});

test('siswa yang login dapat membuka halaman pengerjaan kuis', function () {
    $kuis = kuisDenganDuaSoal();
    $siswa = siswaPengujiKuis();

    $this->actingAs($siswa, 'siswa')
        ->get(route('kuis.play', $kuis))
        ->assertOk()
        ->assertSee('Berapa hasil 2 + 2?')
        ->assertSee('Sisa waktu')
        ->assertSee($siswa->nama);
});

test('tamu diarahkan ke login siswa saat membuka halaman pengerjaan kuis', function () {
    $kuis = kuisDenganDuaSoal();

    $this->get(route('kuis.play', $kuis))
        ->assertRedirect(route('login.form', 'siswa'));

    expect(session('url.intended'))->toBe(route('kuis.play', $kuis));
});

test('pengumpulan jawaban menyimpan nilai dan pembahasan untuk siswa yang login', function () {
    $kuis = kuisDenganDuaSoal();
    $siswa = siswaPengujiKuis();
    $soal = $kuis->soal;
    $idBenarPertama = $soal[0]->opsiJawaban->firstWhere('is_benar', true)->id_opsi;
    $idSalahKedua = $soal[1]->opsiJawaban->firstWhere('is_benar', false)->id_opsi;

    $respons = $this->actingAs($siswa, 'siswa')->postJson(route('kuis.submit', $kuis), [
        'answers' => [
            $soal[0]->id_soal => $idBenarPertama,
            $soal[1]->id_soal => $idSalahKedua,
        ],
    ]);

    $respons->assertOk()->assertJsonStructure(['redirect']);

    $hasil = HasilKuis::firstOrFail();
    expect((float) $hasil->total_nilai)->toBe(50.0)
        ->and($hasil->nama_peserta)->toBe($siswa->nama)
        ->and((int) $hasil->id_siswa)->toBe($siswa->id_siswa)
        ->and($hasil->benar_count)->toBe(1)
        ->and($hasil->salah_count)->toBe(1)
        ->and($hasil->jawaban()->count())->toBe(2);

    $this->get($respons->json('redirect'))
        ->assertOk()
        ->assertSee('Pembahasan jawaban')
        ->assertSee('Dua ditambah dua sama dengan empat.');
});

test('tamu tidak dapat mengumpulkan jawaban kuis', function () {
    $kuis = kuisDenganDuaSoal();

    $this->postJson(route('kuis.submit', $kuis), ['answers' => []])
        ->assertRedirect(route('login.form', 'siswa'));

    expect(HasilKuis::count())->toBe(0);
});

test('nama peserta diambil dari akun siswa, bukan dari kiriman form', function () {
    $kuis = kuisDenganDuaSoal();
    $siswa = siswaPengujiKuis();

    $this->actingAs($siswa, 'siswa')->postJson(route('kuis.submit', $kuis), [
        'nama' => 'Nama Palsu',
        'answers' => [],
    ])->assertOk();

    expect(HasilKuis::firstOrFail()->nama_peserta)->toBe($siswa->nama);
});

test('halaman hasil menolak hasil milik kuis lain', function () {
    $kuisPertama = kuisDenganDuaSoal();
    $kuisKedua = kuisDenganDuaSoal(['judul_kuis' => 'Kuis Lain']);
    $siswa = siswaPengujiKuis();

    $hasil = HasilKuis::create([
        'id_siswa' => $siswa->id_siswa,
        'id_kuis' => $kuisPertama->id_kuis,
        'nama_peserta' => $siswa->nama,
        'total_nilai' => 100,
        'status' => HasilKuis::STATUS_SELESAI,
    ]);

    $this->actingAs($siswa, 'siswa')
        ->get(route('kuis.hasil', [$kuisKedua, $hasil]))
        ->assertNotFound();
});

test('siswa tidak dapat membuka hasil milik siswa lain', function () {
    $kuis = kuisDenganDuaSoal();
    $pemilik = siswaPengujiKuis();
    $penyusup = siswaPengujiKuis();

    $hasil = HasilKuis::create([
        'id_siswa' => $pemilik->id_siswa,
        'id_kuis' => $kuis->id_kuis,
        'nama_peserta' => $pemilik->nama,
        'total_nilai' => 100,
        'status' => HasilKuis::STATUS_SELESAI,
    ]);

    $this->actingAs($penyusup, 'siswa')
        ->get(route('kuis.hasil', [$kuis, $hasil]))
        ->assertNotFound();
});

test('halaman materi dan peringkat dapat dibuka', function () {
    kuisDenganDuaSoal();

    $this->get(route('materi.index'))->assertOk()->assertSee('Materi Belajar');
    $this->get(route('peringkat.index'))->assertOk()->assertSee('Filter kuis');
});
