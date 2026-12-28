<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ==========================================
// KEAMANAN API KLINIK
// PEMBUATAN DAN PENCABUTAN TOKEN
// ==========================================

Artisan::command('klinik:token {email} {modul} {--cabut}', function () {

    // Hanya dapat digunakan pada lingkungan lokal dan testing
    if (! app()->environment('local', 'testing')) {
        $this->error('Khusus lokal atau pengujian.');
        return 1;
    }

    // Mengambil nama modul
    $modul = $this->argument('modul');

    // Mencari akun berdasarkan email
    $user = \App\Models\User::where(
        'email',
        $this->argument('email')
    )->first();

    // Validasi akun dan modul
    if (! $user || ! in_array($modul, ['dokter', 'poli', 'obat'], true)) {
        $this->error('Akun atau modul tidak valid.');
        return 1;
    }

    // Menentukan nama token berdasarkan modul
    $nama = 'postman-'.$modul;

    // Mencari token lama
    $lama = $user->tokens()->where('name', $nama);

    // Mencabut token apabila menggunakan opsi --cabut
    if ($this->option('cabut')) {
        $this->info('Token dicabut: '.$lama->delete());
        return 0;
    }

    // Pemeriksaan hak akses berdasarkan role
    $boleh = $user->role === 'admin'
        || ($user->role === 'petugas' && $modul === 'obat');

    // Menolak pengguna yang tidak memiliki hak akses
    if (! $boleh) {
        $this->error('Peran tidak berhak atas modul ini.');
        return 1;
    }

    // Menghapus token lama pada modul yang sama
    $lama->delete();

    // Membuat token baru dengan masa berlaku 2 jam
    $token = $user->createToken(
        $nama,
        [$modul],
        now()->addHours(2)
    );

    // Menampilkan informasi token
    $this->info('Token berhasil dibuat.');
    $this->info('Masa berlaku token adalah 2 jam.');
    $this->info('Jaga kerahasiaan token berikut.');

    $this->line($token->plainTextToken);

    return 0;

})->purpose('Membuat dan mencabut token keamanan API Klinik');
