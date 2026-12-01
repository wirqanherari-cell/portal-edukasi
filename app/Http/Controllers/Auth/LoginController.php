<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    /** Guard yang diizinkan login. Mencegah injeksi role sembarang. */
    private const GUARDS = ['admin', 'pengajar', 'siswa'];

    private const REDIRECT_AFTER_LOGIN = [
        'admin' => 'admin.dashboard',
        'pengajar' => 'pengajar.dashboard',
        'siswa' => 'siswa.dashboard',
    ];

    public function showForm(string $role): View
    {
        abort_unless(in_array($role, self::GUARDS, true), 404);

        return view('auth.login', [
            'role' => $role,
            'roles' => self::GUARDS,
        ]);
    }

    public function login(Request $request, string $role): RedirectResponse
    {
        abort_unless(in_array($role, self::GUARDS, true), 404);

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::guard($role)->attempt($credentials)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau password salah untuk peran ini.']);
        }

        // Satu sesi hanya boleh memegang satu peran aktif.
        foreach (self::GUARDS as $guard) {
            if ($guard !== $role) {
                Auth::guard($guard)->logout();
            }
        }

        $request->session()->regenerate();
        $request->session()->put('active_role', $role);

        return redirect()->intended(route(self::REDIRECT_AFTER_LOGIN[$role]));
    }

    public function logout(Request $request, string $role): RedirectResponse
    {
        abort_unless(in_array($role, self::GUARDS, true), 404);

        foreach (self::GUARDS as $guard) {
            Auth::guard($guard)->logout();
        }

        $request->session()->forget('active_role');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah keluar.');
    }
}
