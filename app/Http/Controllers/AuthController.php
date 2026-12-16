<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function login()
    {
        // Jika sudah login, langsung ke dashboard
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.login');
    }

    // Proses autentikasi administrator
    public function authenticate(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Proses login
        if (Auth::attempt($credentials)) {

            // Perbarui session untuk mencegah session fixation
            $request->session()->regenerate();

            // Arahkan ke dashboard
            return redirect()->route('admin.dashboard');
        }

        // Jika login gagal
        return back()
            ->with('error', 'Username atau password salah!')
            ->withInput($request->only('username'));
    }

    // Proses logout administrator
    public function logout(Request $request)
    {
        // Keluar dari autentikasi
        Auth::logout();

        // Hapus session lama
        $request->session()->invalidate();

        // Buat token CSRF baru
        $request->session()->regenerateToken();

        // Kembali ke halaman login
        return redirect()->route('login')
            ->with('success', 'Berhasil logout.');
    }
}
