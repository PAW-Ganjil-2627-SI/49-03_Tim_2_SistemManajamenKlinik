<?php

namespace Database\Seeders;

use App\Models\{Dokter, Kunjungan, Obat, Pasien, Poli};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RelasiKlinikSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local') ||
            DB::connection()->getDatabaseName() !== 'klinik_relasi_07') {
            throw new \RuntimeException('Pilih database uji lokal.');
        }

        DB::transaction(function () {
            $p = Pasien::firstOrCreate(['rekam_medis' => 'UJI-07'], [
                'nama_pasien' => 'Pasien Demo', 'domisili' => 'Kota Uji',
                'kontak_darurat' => '0000000000',
            ]);
            $d = Dokter::firstOrCreate(['no_sip' => 'SIP-UJI-07'], [
                'nama_dokter' => 'Dokter Demo', 'spesialisasi' => 'Umum',
            ]);
            $r = Poli::firstOrCreate(['kode_ruangan' => 'P-07'], [
                'nama_poli' => 'Poli Demo', 'lokasi_gedung' => 'A',
                'inventaris_alat' => 'Meja',
            ]);
            $k = Kunjungan::firstOrCreate([
                'pasien_id' => $p->id, 'dokter_id' => $d->id,
                'poli_id' => $r->id,
                'waktu_kunjungan' => '2026-12-01 09:00:00',
            ]);
            foreach (['Demo A' => 2, 'Demo B' => 1] as $nama => $n) {
                $o = Obat::firstOrCreate(['nama_obat' => $nama], [
                    'kategori' => 'Uji', 'sediaan' => 'Contoh',
                    'pabrikan' => 'Simulasi',
                ]);
                $k->detailResep()->updateOrCreate(
                    ['obat_id' => $o->id], ['jumlah' => $n]
                );
            }
        });
    }
}