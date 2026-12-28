<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class KeamananApiTest extends TestCase
{
    use RefreshDatabase;

    // 1. Menguji akses API tanpa token
    public function test_tamu_ditolak(): void
    {
        foreach (['dokters', 'obat', 'pasien', 'poli'] as $path) {
            $this->getJson('/api/'.$path)
                ->assertUnauthorized();
        }
    }

    // 2. Menguji perubahan data tanpa token
    public function test_tulis_tanpa_token(): void
    {
        foreach (['dokters', 'pasien', 'poli'] as $path) {
            $url = '/api/'.$path;

            $this->postJson($url)
                ->assertUnauthorized();

            $this->patchJson($url.'/1')
                ->assertUnauthorized();

            $this->deleteJson($url.'/1')
                ->assertUnauthorized();
        }
    }

    // 3. Menguji pengguna dengan role yang salah
    public function test_peran_salah(): void
    {
        $u = User::factory()->create([
            'role' => 'petugas'
        ]);

        Sanctum::actingAs($u, ['dokter']);

        $this->getJson('/api/dokters')
            ->assertForbidden();
    }

    // 4. Menguji token dengan izin yang salah
    public function test_izin_salah(): void
    {
        $u = User::factory()->create([
            'role' => 'admin'
        ]);

        Sanctum::actingAs($u, ['pasien']);

        $this->getJson('/api/dokters')
            ->assertForbidden();

        $this->getJson('/api/obat')
            ->assertForbidden();
    }

    // 5. Menguji token yang sudah kedaluwarsa
    public function test_token_kedaluwarsa(): void
    {
        $u = User::factory()->create([
            'role' => 'admin'
        ]);

        $t = $u->createToken(
            'uji',
            ['dokter'],
            now()->subMinute()
        );

        $this->withToken($t->plainTextToken)
            ->getJson('/api/dokters')
            ->assertUnauthorized();
    }

    // 6. Menguji keamanan katalog obat pada website
    public function test_katalog_web(): void
    {
        $this->get('/obat-api/data')
            ->assertRedirect('/login');

        $u = User::factory()->create([
            'role' => 'petugas'
        ]);

        $this->actingAs($u)
            ->getJson('/obat-api/data')
            ->assertOk();
    }
}