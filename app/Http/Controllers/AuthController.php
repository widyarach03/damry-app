<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // MEMBUAT CAPTCHA ACAK
    public function captcha(Request $request)
    {
        $characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $code = '';

        for ($i = 0; $i < 6; $i++) {
            $code .= $characters[random_int(
                0,
                strlen($characters) - 1
            )];
        }

        $request->session()->put(
            'captcha_hash',
            hash('sha256', $code)
        );

        $request->session()->put(
            'captcha_expires',
            now()->addMinutes(5)->timestamp
        );

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="240" height="65">';
        $svg .= '<rect width="240" height="65" rx="8" fill="#f4dddd"/>';

        // Garis pengganggu
        for ($i = 0; $i < 7; $i++) {
            $svg .= '<line x1="' . random_int(0, 240) .
                '" y1="' . random_int(0, 65) .
                '" x2="' . random_int(0, 240) .
                '" y2="' . random_int(0, 65) .
                '" stroke="#b08080" stroke-width="1"/>';
        }

        // Titik pengganggu
        for ($i = 0; $i < 70; $i++) {
            $svg .= '<circle cx="' . random_int(0, 240) .
                '" cy="' . random_int(0, 65) .
                '" r="1" fill="#a87878"/>';
        }

        // Menampilkan karakter CAPTCHA
        for ($i = 0; $i < 6; $i++) {
            $x = 25 + ($i * 38);
            $y = random_int(39, 48);
            $angle = random_int(-20, 20);

            $svg .= '<text x="' . $x .
                '" y="' . $y .
                '" font-size="30" font-family="monospace"
                font-weight="bold" fill="#421919"
                text-anchor="middle" transform="rotate(' .
                $angle . ' ' . $x . ' ' . $y . ')">' .
                $code[$i] . '</text>';
        }

        $svg .= '</svg>';

        return response($svg, 200)
            ->header('Content-Type', 'image/svg+xml')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate')
            ->header('X-Content-Type-Options', 'nosniff');
    }

    // PROSES REGISTER ANGGOTA
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',

            'phone' => [
                'required',
                'string',
                'max:20',
                'unique:anggota,telepon',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:anggota,email',
                'unique:admin,email',
            ],

            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],

        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama maksimal 100 karakter.',
            'phone.required' => 'Nomor HP wajib diisi.',
            'phone.unique' => 'Nomor HP sudah terdaftar.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.mixed' => 'Password harus mengandung huruf besar dan huruf kecil.',
            'password.numbers' => 'Password harus mengandung minimal 1 angka.',
            'password.symbols' => 'Password harus mengandung minimal 1 simbol.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $user = new User();

        $user->nama = $request->name;
        $user->telepon = $request->phone;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);

        $user->save();

        return redirect()->route('login')
            ->with('success', 'Register berhasil! Silakan login.');
    }

    // PROSES LOGIN ADMIN DAN ANGGOTA
    public function login(Request $request)
    {
        $request->validate([
            'identifier' => 'required|string|max:255',
            'password' => 'required|string',
            'captcha' => 'required|string|size:6',
        ], [
            'captcha.required' => 'Kode verifikasi wajib diisi.',
            'captcha.size' => 'Kode verifikasi harus terdiri dari 6 karakter.',
        ]);

        // Mengambil dan menghapus CAPTCHA dari session
        $captchaHash = $request->session()->pull('captcha_hash');
        $captchaExpires = $request->session()->pull('captcha_expires');

        // Memeriksa masa berlaku CAPTCHA
        if (!$captchaHash || !$captchaExpires ||
            now()->timestamp >= $captchaExpires) {

            return back()
                ->withInput($request->only('identifier'))
                ->with(
                    'login_error',
                    'Kode verifikasi kedaluwarsa. Silakan coba lagi.'
                );
        }

        // Memeriksa jawaban CAPTCHA
        $inputHash = hash(
            'sha256',
            strtoupper(trim($request->input('captcha')))
        );

        if (!hash_equals($captchaHash, $inputHash)) {
            return back()
                ->withInput($request->only('identifier'))
                ->with(
                    'login_error',
                    'Kode verifikasi salah. Silakan coba lagi.'
                );
        }

        $identifier = trim($request->identifier);

        // MENCARI AKUN ADMIN BERDASARKAN EMAIL
        $admin = Admin::where('email', $identifier)
            ->first();

        if ($admin && Hash::check(
            $request->password,
            $admin->password
        )) {
            Auth::guard('web')->logout();

            Auth::guard('admin')->login($admin);

            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        // MENCARI AKUN ANGGOTA BERDASARKAN EMAIL ATAU NOMOR HP
        $user = User::where('email', $identifier)
            ->orWhere('telepon', $identifier)
            ->first();

        if ($user && Hash::check(
            $request->password,
            $user->password
        )) {
            Auth::guard('admin')->logout();

            Auth::guard('web')->login($user);

            $request->session()->regenerate();

            return redirect()->route('berandas');
        }

        // Jika akun atau password salah
        return back()
            ->withInput($request->only('identifier'))
            ->with(
                'login_error',
                'Email/nomor HP atau password salah.'
            );
    }

    // LOGOUT ADMIN DAN ANGGOTA
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}