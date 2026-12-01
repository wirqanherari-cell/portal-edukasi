<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Admin;
use App\Models\Pengajar;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /** Peran yang boleh mendaftar. Admin hanya dibuat oleh admin yang login. */
    private const GUARDS = ['admin', 'pengajar', 'siswa'];

    private const MODELS = [
        'admin' => Admin::class,
        'pengajar' => Pengajar::class,
        'siswa' => Siswa::class,
    ];

    private const REDIRECT_AFTER_REGISTER = [
        'admin' => 'admin.dashboard',
        'pengajar' => 'pengajar.dashboard',
        'siswa' => 'siswa.dashboard',
    ];

    public function showForm(string $role): View
    {
        abort_unless(in_array($role, self::GUARDS, true), 404);

        return view('auth.register', [
            'role' => $role,
            'roles' => $role === 'admin' ? ['admin'] : ['siswa', 'pengajar'],
        ]);
    }

    public function register(RegisterRequest $request, string $role): RedirectResponse
    {
        abort_unless(in_array($role, self::GUARDS, true), 404);

        $model = self::MODELS[$role];
        $pengguna = $model::create($request->validated());

        // Admin yang membuat admin lain tetap menggunakan sesinya sendiri.
        // Peran publik langsung login agar akunnya siap dipakai.
        $tetapSebagaiAdmin = $role === 'admin' && Auth::guard('admin')->check();

        if (! $tetapSebagaiAdmin) {
            foreach (self::GUARDS as $guard) {
                if ($guard !== $role) {
                    Auth::guard($guard)->logout();
                }
            }

            Auth::guard($role)->login($pengguna);
        }

        $request->session()->regenerate();
        $request->session()->put('active_role', $role);

        $pesan = $role === 'admin'
            ? 'Admin baru berhasil ditambahkan.'
            : 'Registrasi berhasil! Selamat datang di Portal Edukasi.';

        return redirect()->route(self::REDIRECT_AFTER_REGISTER[$role])->with('success', $pesan);
    }
}
