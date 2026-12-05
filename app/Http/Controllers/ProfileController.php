<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // PROSES UPDATE PROFIL
    public function update(Request $request)
    {
        $user = Auth::guard('web')->user();

        // VALIDASI DATA PROFIL
        $request->validate([
            'name' => 'required|string|max:100',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('anggota', 'email')
                    ->ignore($user->id_anggota, 'id_anggota'),
                Rule::unique('admin', 'email'),
            ],

            'phone' => [
                'required',
                'string',
                'max:20',
                Rule::unique('anggota', 'telepon')
                    ->ignore($user->id_anggota, 'id_anggota'),
            ],

            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama maksimal 100 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'phone.required' => 'Nomor HP wajib diisi.',
            'phone.unique' => 'Nomor HP sudah digunakan oleh akun lain.',
            'profile_photo.image' => 'File harus berupa gambar.',
            'profile_photo.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'profile_photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        // UPDATE DATA ANGGOTA
        $user->nama = $request->name;
        $user->email = $request->email;
        $user->telepon = $request->phone;

        $oldPhoto = $user->profile_photo;
        $newPhoto = null;

        // PROSES UPLOAD FOTO PROFIL
        if ($request->hasFile('profile_photo')) {

            $newPhoto = $request->file('profile_photo')
                ->store('profile-photos', 'public');

            if (!$newPhoto) {
                return back()->withErrors([
                    'profile_photo' => 'Foto gagal diunggah.'
                ])->withInput();
            }

            $user->profile_photo = $newPhoto;
        }

        // SIMPAN PERUBAHAN KE DATABASE
        try {

            $user->save();

        } catch (\Throwable $e) {

            if ($newPhoto) {
                Storage::disk('public')->delete($newPhoto);
            }

            throw $e;
        }

        // HAPUS FOTO PROFIL LAMA
        if ($newPhoto && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        // KEMBALI KE HALAMAN PROFIL
        return redirect()->route('profil')
            ->with('success', 'Profil berhasil diperbarui!');
    }
}