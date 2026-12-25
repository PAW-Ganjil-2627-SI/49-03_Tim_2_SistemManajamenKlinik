<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DokterController extends Controller
{
    public function index()
    {
        $dokters = Dokter::all();
        return view('dokters.index', compact('dokters'));
    }

    public function create()
    {
        return view('dokters.form');
    }

private function validasiDokter(
    Request $request,
    ?Dokter $dokter = null
): array
{
    return $request->validate([
        'nama_dokter' => 'required',

        'no_sip' => [
            'required',
            'string',
            'max:100',
            Rule::unique('dokters', 'no_sip')->ignore($dokter),
        ],

        'spesialisasi' => 'required',
        'no_telepon'   => 'nullable',

    ], [
        'no_sip.required' => 'Nomor SIP wajib diisi.',
        'no_sip.string'   => 'Nomor SIP harus berupa teks.',
        'no_sip.max'      => 'Nomor SIP maksimal 100 karakter.',
        'no_sip.unique'   => 'Nomor SIP sudah digunakan dokter lain.',
    ]);
}

public function store(Request $request)
{
    Dokter::create($this->validasiDokter($request));

    return redirect()->route('dokters.index')
        ->with('sukses', 'Data dokter berhasil ditambahkan!');
}

    public function edit(Dokter $dokter)
    {
        return view('dokters.form', compact('dokter'));
    }

    public function update(Request $request, Dokter $dokter)
    {
        $dokter->update(
            $this->validasiDokter($request, $dokter)
        );

         return redirect()->route('dokters.index')
            ->with('sukses', 'Data dokter berhasil diperbarui!');
    }

    public function destroy(Dokter $dokter)
    {
        $dokter->delete();

        return redirect()->route('dokters.index')
            ->with('sukses', 'Data dokter berhasil dihapus!');
    }
}