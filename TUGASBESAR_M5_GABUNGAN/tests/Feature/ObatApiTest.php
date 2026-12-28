<?php

namespace Tests\Feature;

use App\Models\Obat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ObatApiTest extends TestCase
{
    use RefreshDatabase;
    public function test_obat_can_be_listed_searched_and_viewed(): void
    {
        $user = \App\Models\User::factory()->create(['role' => 'petugas']);

        \Laravel\Sanctum\Sanctum::actingAs($user, ['obat']);
        $obat = Obat::create([
            'nama_obat' => 'Paracetamol 500smg',
            'kategori' => 'Analgesik',
            'sediaan' => 'Tablet',
            'pabrikan' => 'Kimia Farma',
        ]);

        Obat::create([
            'nama_obat' => 'Vitamin C',
            'kategori' => 'Vitamin',
            'sediaan' => 'Tablet',
            'pabrikan' => 'Dexa Medica',
        ]);

        $this->getJson('/api/obat?search=para')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.data.0.id', $obat->id)
            ->assertJsonCount(1, 'data.data');

        $this->getJson('/api/obat/'.$obat->id)
            ->assertOk()
            ->assertJsonPath('data.id', $obat->id);

        $this->getJson('/api/obat/99999')
            ->assertNotFound()
            ->assertJsonPath('success', false);
    }

    public function test_obat_api_does_not_allow_mutations(): void
    {
        $this->postJson('/api/obat', [])
            ->assertStatus(405);

        $this->putJson('/api/obat/1', [])
            ->assertStatus(405);

        $this->patchJson('/api/obat/1', [])
            ->assertStatus(405);

        $this->deleteJson('/api/obat/1')
            ->assertStatus(405);
    }
}
