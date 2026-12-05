<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Membuat akun Admin DAMRY.
     */
    public function run(): void
    {
        $email = 'admin@damry.id';
        $username = 'admin';

        // Mencegah pembuatan akun dengan email yang sama
        if (
            Admin::where('email', $email)->exists() ||
            Admin::where('username', $username)->exists() ||
            User::where('email', $email)->exists()
        ) {
            $this->command->warn('Email atau username Admin sudah terdaftar.');
            return;
        }

        // Memasukkan password melalui terminal
        $password = $this->command->secret('Masukkan password Admin');

        if (!$password || strlen($password) < 12) {
            $this->command->error('Password minimal 12 karakter.');
            return;
        }

        $admin = new Admin();

        $admin->username = $username;
        $admin->nama = 'Admin DAMRY';
        $admin->email = $email;
        $admin->password = Hash::make($password);
        $admin->save();

        $this->command->info('Akun Admin DAMRY berhasil dibuat.');
    }
}