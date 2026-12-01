<?php

use App\Models\Admin;
use App\Models\Kuis;
use App\Models\Pengajar;
use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;

uses(RefreshDatabase::class);

function akunPeran(string $peran): Admin|Pengajar|Siswa
{
    return match ($peran) {
        'admin' => Admin::create([
            'nama' => 'Admin Uji',
            'email' => 'admin-uji@portal.test',
            'password' => 'password',
        ]),
        'pengajar' => Pengajar::create([
            'nama' => 'Pengajar Uji',
            'email' => 'pengajar-uji@portal.test',
            'password' => 'password',
        ]),
        'siswa' => Siswa::create([
            'nama' => 'Siswa Uji',
            'email' => 'siswa-uji@portal.test',
            'password' => 'password',
        ]),
    };
}

test('form login dapat dibuka untuk setiap peran', function (string $peran) {
    $this->get(route('login.form', $peran))
        ->assertOk()
        ->assertSee('Masuk')
        ->assertSee(ucfirst($peran));
})->with(['admin', 'pengajar', 'siswa']);

test('peran yang tidak dikenal tidak memiliki rute login', function () {
    $this->get('/login/kepala-sekolah')->assertNotFound();
    $this->post('/login/kepala-sekolah', [])->assertNotFound();
});

test('tamu yang membuka dashboard diarahkan ke form login sesuai peran', function (string $peran) {
    $this->get(route($peran.'.dashboard'))
        ->assertRedirect(route('login.form', $peran));
})->with(['admin', 'pengajar', 'siswa']);

test('pengguna dapat login dan diarahkan ke dashboard perannya', function (string $peran) {
    $akun = akunPeran($peran);

    $respons = $this->post(route('login.attempt', $peran), [
        'email' => $akun->email,
        'password' => 'password',
    ]);

    $respons->assertRedirect(route($peran.'.dashboard'));

    $this->followingRedirects()
        ->get(route($peran.'.dashboard'))
        ->assertOk()
        ->assertSee($akun->nama);

    expect(session('active_role'))->toBe($peran);
})->with(['admin', 'pengajar', 'siswa']);

test('login dengan password salah menampilkan pesan error', function () {
    $akun = akunPeran('siswa');

    $this->from(route('login.form', 'siswa'))
        ->post(route('login.attempt', 'siswa'), [
            'email' => $akun->email,
            'password' => 'salah',
        ])
        ->assertRedirect(route('login.form', 'siswa'))
        ->assertSessionHasErrors('email');

    $this->get(route('siswa.dashboard'))
        ->assertRedirect(route('login.form', 'siswa'));
});

test('login dengan email yang tidak terdaftar di peran tersebut ditolak', function () {
    akunPeran('siswa');

    $this->post(route('login.attempt', 'admin'), [
        'email' => 'siswa-uji@portal.test',
        'password' => 'password',
    ])->assertSessionHasErrors('email');

    $this->get(route('admin.dashboard'))
        ->assertRedirect(route('login.form', 'admin'));
});

test('siswa yang login tidak dapat membuka area admin dan pengajar', function () {
    $this->actingAs(akunPeran('siswa'), 'siswa');

    $this->get(route('admin.dashboard'))
        ->assertRedirect(route('login.form', 'admin'));
    $this->get(route('pengajar.dashboard'))
        ->assertRedirect(route('login.form', 'pengajar'));
    $this->get(route('siswa.dashboard'))->assertOk();
});

test('login sebagai peran lain menghapus sesi peran sebelumnya', function () {
    $this->post(route('login.attempt', 'siswa'), [
        'email' => akunPeran('siswa')->email,
        'password' => 'password',
    ])->assertRedirect(route('siswa.dashboard'));

    $admin = akunPeran('admin');
    $this->post(route('login.attempt', 'admin'), [
        'email' => $admin->email,
        'password' => 'password',
    ])->assertRedirect(route('admin.dashboard'));

    expect(Auth::guard('siswa')->check())->toBeFalse()
        ->and(Auth::guard('admin')->check())->toBeTrue()
        ->and(session('active_role'))->toBe('admin');
});

test('logout mengakhiri sesi peran dan mengembalikan ke beranda', function () {
    $akun = akunPeran('pengajar');
    $this->post(route('login.attempt', 'pengajar'), [
        'email' => $akun->email,
        'password' => 'password',
    ])->assertRedirect(route('pengajar.dashboard'));

    $this->post(route('logout', 'pengajar'))
        ->assertRedirect(route('home'));

    $this->get(route('pengajar.dashboard'))
        ->assertRedirect(route('login.form', 'pengajar'));
});

test('tamu dapat melihat daftar kuis tetapi tidak mengerjakannya', function () {
    $this->get(route('kuis.index'))->assertOk()->assertSee('Kuis');

    $kuis = Kuis::create([
        'judul_kuis' => 'Kuis Uji Tamu',
        'deskripsi' => 'Deskripsi kuis uji.',
        'kategori' => 'Matematika',
        'tingkat' => 'Dasar',
        'durasi_menit' => 10,
    ]);

    $this->get(route('kuis.play', $kuis))
        ->assertRedirect(route('login.form', 'siswa'));
});

test('seluruh halaman utama area peran dapat dibuka', function (string $peran, string $rute) {
    $this->actingAs(akunPeran($peran), $peran)
        ->get(route($rute))
        ->assertOk();
})->with([
    ['admin', 'admin.dashboard'],
    ['admin', 'admin.kuis.index'],
    ['admin', 'admin.hasil.index'],
    ['pengajar', 'pengajar.dashboard'],
    ['pengajar', 'pengajar.materi.index'],
    ['pengajar', 'pengajar.materi.create'],
    ['pengajar', 'pengajar.kuis.index'],
    ['pengajar', 'pengajar.kuis.create'],
    ['pengajar', 'pengajar.koreksi.index'],
    ['siswa', 'siswa.dashboard'],
    ['siswa', 'siswa.materi.index'],
    ['siswa', 'siswa.kuis.index'],
    ['siswa', 'siswa.riwayat.index'],
]);
