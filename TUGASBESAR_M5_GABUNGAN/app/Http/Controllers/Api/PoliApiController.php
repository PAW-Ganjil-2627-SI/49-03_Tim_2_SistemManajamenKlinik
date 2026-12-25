<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Poli;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PoliApiController extends Controller
{
    // GET - Menampilkan seluruh ruangan poliklinik
    public function index(Request $request): JsonResponse
    {
        $filter = $request->validate([
            'search' => 'nullable|string|max:255',
            'page' => 'sometimes|integer|min:1|max:1000000',
            'per_page' => 'sometimes|integer|min:1|max:100',
        ]);

        $query = Poli::query();

        // Pencarian berdasarkan kode, nama poli, dan lokasi
        if (isset($filter['search'])) {
            $kata = '%' . $filter['search'] . '%';

            $query->where(function ($q) use ($kata) {
                $q->where('kode_ruangan', 'like', $kata)
                    ->orWhere('nama_poli', 'like', $kata)
                    ->orWhere('lokasi_gedung', 'like', $kata);
            });
        }

        $daftar = $query->orderBy('kode_ruangan')
            ->paginate($filter['per_page'] ?? 10)
            ->appends($filter);

        return $this->hasil(
            'Daftar ruangan poliklinik berhasil diambil.',
            $daftar
        );
    }

    // POST - Menambahkan ruangan poliklinik
    public function store(Request $request): JsonResponse
    {
        $baru = Poli::create($this->validasi($request));

        return $this->hasil(
            'Ruangan poliklinik berhasil ditambahkan.',
            $baru,
            201
        );
    }

    // GET - Menampilkan detail ruangan berdasarkan ID
    public function show(string $poli): JsonResponse
    {
        return $this->hasil(
            'Detail ruangan poliklinik berhasil diambil.',
            Poli::findOrFail($poli)
        );
    }

    // PUT/PATCH - Memperbarui ruangan poliklinik
    public function update(
        Request $request,
        string $poli
    ): JsonResponse {
        $data = Poli::findOrFail($poli);

        $data->update($this->validasi($request, $data));

        return $this->hasil(
            'Data ruangan poliklinik berhasil diperbarui.',
            $data
        );
    }

    // DELETE - Menghapus ruangan poliklinik
    public function destroy(string $poli): JsonResponse
    {
        Poli::findOrFail($poli)->delete();

        return $this->hasil(
            'Ruangan poliklinik berhasil dihapus.',
            null
        );
    }

    // Validasi data ruangan poliklinik
    private function validasi(
        Request $request,
        ?Poli $poli = null
    ): array {
        $wajib = $request->isMethod('patch')
            ? ['sometimes', 'required']
            : ['required'];

        $aturan = [
            'kode_ruangan' => [
                ...$wajib,
                'string',
                'max:50',
                Rule::unique('polis', 'kode_ruangan')
                    ->ignore($poli),
            ],

            'nama_poli' => [
                ...$wajib,
                'string',
                'max:50',
            ],

            'lokasi_gedung' => [
                ...$wajib,
                'string',
                'max:100',
            ],

            'inventaris_alat' => [
                'nullable',
                'string',
            ],
        ];

        return validator($request->post(), $aturan, [
            'kode_ruangan.unique' =>
                'Kode ruangan sudah digunakan.',

            'required' =>
                'Kolom :attribute wajib diisi.',

            'string' =>
                'Kolom :attribute harus berupa teks.',

            'max.string' =>
                'Kolom :attribute maksimal :max karakter.',

        ])->after(function ($validator) use ($aturan) {

            if (! array_intersect_key(
                $validator->getData(),
                $aturan
            )) {
                $validator->errors()->add(
                    'data',
                    'Kirim minimal satu kolom ruangan poliklinik.'
                );
            }

        })->validate();
    }

    // Format respons JSON
    private function hasil(
        string $pesan,
        mixed $data,
        int $status = 200
    ): JsonResponse {
        return response()->json([
            'success' => true,
            'message' => $pesan,
            'data' => $data,
        ], $status)->header(
            'Cache-Control',
            'private, no-store'
        );
    }
}