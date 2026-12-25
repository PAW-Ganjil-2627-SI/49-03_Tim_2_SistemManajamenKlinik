<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class TokenPasien extends Command
{
    protected $signature = 'pasien:token {email} {--cabut}';

    protected $description = 'Buat atau cabut token Postman untuk pengujian lokal API pasien';

    public function handle(): int
    {
        if (! app()->environment('local', 'testing')) {
            $this->error('Perintah khusus lingkungan lokal atau pengujian.');
            return self::FAILURE;
        }

        $admin = User::where('email', $this->argument('email'))
            ->where('role', 'admin')->first();

        if (! $admin) {
            $this->error('Email admin tidak ditemukan. Periksa akun yang digunakan.');
            return self::FAILURE;
        }

        $nama = 'postman-pasien';
        $admin->tokens()->where('name', $nama)->delete();

        if ($this->option('cabut')) {
            $this->info('Token Postman pasien sudah dicabut.');
            return self::SUCCESS;
        }

        $token = $admin->createToken($nama, ['pasien'], now()->addHours(2));
        $this->info('Token berlaku 2 jam. Salin seluruh baris berikut dan jaga kerahasiaannya.');
        $this->line($token->plainTextToken);

        return self::SUCCESS;
    }
}