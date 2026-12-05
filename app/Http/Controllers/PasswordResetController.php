<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Validation\Rules\Password as PasswordRule;

class PasswordResetController extends Controller
{
    // PROSES PERMINTAAN RESET PASSWORD
    public function send(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
        ]);

        try {

            Password::broker('users')->sendResetLink([
                'nama' => $data['name'],
                'telepon' => $data['phone'],
                'email' => $data['email'],
            ]);

        } catch (\Exception $e) {
            report($e);
        }

        return redirect()->route('password.sent');
    }

    // HALAMAN MEMBUAT PASSWORD BARU
    public function show(Request $request, string $token)
    {
        return view('reset-password-new', [
            'token' => $token,
            'email' => $request->query('email', '')
        ]);
    }

    // PROSES UPDATE PASSWORD BARU
    public function update(Request $request)
    {
        $data = $request->validate([
            'token' => 'required|string',
            'email' => 'required|email',
            'password' => [
                'required',
                'string',
                'confirmed',
                PasswordRule::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
        ], [
            'token.required' => 'Token reset password tidak ditemukan.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.mixed' => 'Password harus mengandung huruf besar dan huruf kecil.',
            'password.numbers' => 'Password harus mengandung minimal 1 angka.',
            'password.symbols' => 'Password harus mengandung minimal 1 simbol.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $status = Password::broker('users')->reset(
            $data,
            function ($user, $password) {

                $user->forceFill([
                    'password' => Hash::make($password)
                ]);

                $user->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with(
                'success',
                'Password berhasil diubah. Silakan login.'
            );
        }

        return back()->withErrors([
            'email' => 'Link reset tidak valid atau sudah kedaluwarsa. Silakan ajukan ulang.'
        ]);
    }
}