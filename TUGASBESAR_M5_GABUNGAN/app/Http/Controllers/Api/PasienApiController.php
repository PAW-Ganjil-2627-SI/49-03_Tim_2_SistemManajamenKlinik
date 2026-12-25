<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pasien;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PasienApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filter = $request->validate([
            'search' => 'nullable|string|max:255',
            'page' => 'sometimes|integer|min:1|max:1000000',
            'per_page' => 'sometimes|integer|min:1|max:100',
        ]);

        $query = Pasien::query();
        if (isset($filter['search'])) {
            $kata = '%' . $filter['search'] . '%';
            $query->where(function ($q) use ($kata) {
                $q->where('nama_pasien', 'like', $kata)
                    ->orWhere('rekam_medis', 'like', $kata);
            });
        }

        $daftar = $query->orderBy('rekam_medis')
            ->paginate($filter['per_page'] ?? 10)
            ->appends($filter);

        return $this->hasil('Daftar pasien berhasil diambil.', $daftar);
    }

    public function store(Request $request): JsonResponse
    {
        $baru = Pasien::create($this->validasi($request));

        return $this->hasil('Pasien berhasil ditambahkan.', $baru, 201);
    }

    public function show(string $pasien): JsonResponse
    {
        return $this->hasil('Detail pasien berhasil diambil.', Pasien::findOrFail($pasien));
    }

    public function update(Request $request, string $pasien): JsonResponse
    {
        $data = Pasien::findOrFail($pasien);
        $data->update($this->validasi($request, $data));

        return $this->hasil('Data pasien berhasil diperbarui.', $data);
    }

    public function destroy(string $pasien): JsonResponse
    {
        Pasien::findOrFail($pasien)->delete();

        return $this->hasil('Pasien berhasil dihapus.', null);
    }

    private function validasi(Request $request, ?Pasien $pasien = null): array
    {
        // PUT memerlukan semua kolom. PATCH menerima satu atau lebih kolom.
        $wajib = $request->isMethod('patch') ? ['sometimes', 'required'] : ['required'];
        $aturan = [
            'rekam_medis' => [
                ...$wajib, 'string', 'max:50',
                Rule::unique('pasiens', 'rekam_medis')->ignore($pasien),
            ],
            'nama_pasien' => [...$wajib, 'string', 'max:255'],
            'domisili' => [...$wajib, 'string'],
            'kontak_darurat' => [...$wajib, 'string', 'max:50'],
        ];

        return validator($request->post(), $aturan, [
            'rekam_medis.unique' => 'Nomor rekam medis sudah digunakan.',
            'required' => 'Kolom :attribute wajib diisi.',
            'string' => 'Kolom :attribute harus berupa teks.',
            'max.string' => 'Kolom :attribute maksimal :max karakter.',
        ])->after(function ($validator) use ($aturan) {
            if (! array_intersect_key($validator->getData(), $aturan)) {
                $validator->errors()->add('data', 'Kirim minimal satu kolom pasien.');
            }
        })->validate();
    }

    private function hasil(string $pesan, mixed $data, int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $pesan,
            'data' => $data,
        ], $status)->header('Cache-Control', 'private, no-store');
    }
}