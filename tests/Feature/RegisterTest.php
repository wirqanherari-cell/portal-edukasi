<?php

use App\Models\Admin;
use App\Models\Pengajar;
use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

function adminPembuat(): Admin
{
    return Admin::create([
        'nama' => 'Admin Pembuat',
        'email' => 'admin-pembuat@portal.test',
        'password' => 'password',
    ]);
}

function dataRegister(string $email = 'baru@portal.test'): array
{
    return [
        'nama' => 'Pengguna Baru',
        'email' => $email,
        'password' => 'rahasia123',
        'password_confirmation' => 'rahasia123',
    ];
}

test('form register publik dapat dibuka untuk siswa dan pengajar', function (string $peran) {
    $this->get(route('register.form', $peran))
        ->assertOk()
        ->assertSee('Daftar')
        ->assertSee(ucfirst($peran));
})->with(['siswa', 'pengajar']);

test('peran yang tidak dikenal tidak memiliki rute register', function () {
    $this->get('/register/kepala-sekolah')->assertNotFound();
    $this->post('/register/kepala-sekolah', [])->assertNotFound();
});

test('pendaftar siswa langsung login dan diarahkan ke dashboard', function () {
    $this->post(route('register.attempt', 'siswa'), dataRegister())
        ->assertRedirect(route('siswa.dashboard'));

    $siswa = Siswa::where('email', 'baru@portal.test')->firstOrFail();

    expect($siswa->nama)->toBe('Pengguna Baru')
        ->and(Hash::check('rahasia123', $siswa->password))->toBeTrue()
        ->and(Auth::guard('siswa')->check())->toBeTrue()
        ->and(session('active_role'))->toBe('siswa');

    $this->followingRedirects()
        ->get(route('siswa.dashboard'))
        ->assertOk()
        ->assertSee('Pengguna Baru');
});

test('pendaftar pengajar langsung login dan diarahkan ke dashboard', function () {
    $this->post(route('register.attempt', 'pengajar'), dataRegister('guru@portal.test'))
        ->assertRedirect(route('pengajar.dashboard'));

    expect(Pengajar::where('email', 'guru@portal.test')->exists())->toBeTrue()
        ->and(Auth::guard('pengajar')->check())->toBeTrue()
        ->and(session('active_role'))->toBe('pengajar');
});

test('register menolak data kosong dan password yang tidak cocok', function () {
    $this->post(route('register.attempt', 'siswa'), [])
        ->assertSessionHasErrors(['nama', 'email', 'password']);

    $this->post(route('register.attempt', 'siswa'), [
        'nama' => 'Pengguna Baru',
        'email' => 'baru@portal.test',
        'password' => 'rahasia123',
        'password_confirmation' => 'lain12345',
    ])->assertSessionHasErrors('password');
});

test('email yang sudah dipakai pada peran sama tidak boleh didaftarkan ulang', function () {
    Siswa::create([
        'nama' => 'Siswa Lama',
        'email' => 'baru@portal.test',
        'password' => 'password',
    ]);

    $this->post(route('register.attempt', 'siswa'), dataRegister())
        ->assertSessionHasErrors('email');

    expect(Siswa::count())->toBe(1);
});

test('tamu tidak dapat membuka atau mengirim form register admin', function () {
    $this->get(route('register.admin.form'))
        ->assertRedirect(route('login.form', 'admin'));

    $this->post(route('register.admin.attempt'), dataRegister('admin-baru@portal.test'))
        ->assertRedirect(route('login.form', 'admin'));

    expect(Admin::where('email', 'admin-baru@portal.test')->exists())->toBeFalse();
});

test('admin yang login dapat menambah admin lain tanpa kehilangan sesinya', function () {
    $admin = adminPembuat();

    $this->actingAs($admin, 'admin')
        ->get(route('register.admin.form'))
        ->assertOk()
        ->assertSee('Tambah Admin');

    $this->post(route('register.admin.attempt'), dataRegister('admin-baru@portal.test'))
        ->assertRedirect(route('admin.dashboard'))
        ->assertSessionHas('success');

    expect(Admin::where('email', 'admin-baru@portal.test')->exists())->toBeTrue()
        ->and(Auth::guard('admin')->user()->is($admin))->toBeTrue();
});

test('tombol tema tersedia di halaman utama, login, dan register', function (string $url) {
    $this->get($url)
        ->assertOk()
        ->assertSee('theme-toggle')
        ->assertSee('portal-theme');
})->with([
    '/',
    '/login/siswa',
    '/register/siswa',
]);
