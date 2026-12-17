<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Memproses data dari form register.
     */
    public function register(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // 2. Simpan ke Database
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        // 3. Arahkan ke halaman Login dengan pesan sukses
        // (Kita tidak menggunakan Auth::login() di sini agar user login manual)
        return redirect()->route('login')->with('success', 'Akun berhasil dibuat! Silakan login.');
    }

    /**
     * Memproses data dari form login.
     */
    public function login(Request $request)
    {
        // 1. Validasi Input
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Coba Login (Auth::attempt akan mengecek email & password ke database)
        // $request->has('remember') digunakan untuk fitur "Ingat Saya"
        if (Auth::attempt($credentials, $request->has('remember'))) {
            // Keamanan: Regenerate session untuk mencegah serangan Session Fixation
            $request->session()->regenerate();

            // Arahkan ke Dashboard (atau halaman yang tadinya ingin dituju)
            return redirect()->intended('dashboard')->with('success', 'Selamat datang kembali!');
        }

        // 3. Jika Gagal, kembalikan ke halaman login dengan pesan error
        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan salah.',
        ])->onlyInput('email'); // Hanya simpan input email agar user tidak perlu ketik ulang
    }

    /**
     * Memproses logout pengguna.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Hapus session dan buat token CSRF baru
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Anda telah berhasil logout.');
    }
}