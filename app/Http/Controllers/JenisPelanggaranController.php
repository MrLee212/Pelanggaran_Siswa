<?php

namespace App\Http\Controllers;

use App\Models\JenisPelanggaran;
use Illuminate\Http\Request;

class JenisPelanggaranController extends Controller
{
    public function index()
    {
        $jenisPelanggarans = JenisPelanggaran::withCount('pelanggarans')
            ->orderBy('nama')
            ->paginate(10);

        return view('jenis_pelanggaran.index', compact('jenisPelanggarans'));
    }

    public function create()
    {
        return view('jenis_pelanggaran.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateJenisPelanggaran($request);

        JenisPelanggaran::create($data);

        return redirect()->route('jenis-pelanggaran.index')
            ->with('success', 'Jenis pelanggaran berhasil ditambahkan.');
    }

    public function edit(JenisPelanggaran $jenisPelanggaran)
    {
        return view('jenis_pelanggaran.edit', compact('jenisPelanggaran'));
    }

    public function update(Request $request, JenisPelanggaran $jenisPelanggaran)
    {
        $data = $this->validateJenisPelanggaran($request, $jenisPelanggaran);

        $jenisPelanggaran->update($data);

        return redirect()->route('jenis-pelanggaran.index')
            ->with('success', 'Jenis pelanggaran berhasil diperbarui.');
    }

    public function destroy(JenisPelanggaran $jenisPelanggaran)
    {
        if ($jenisPelanggaran->pelanggarans()->exists()) {
            return back()->with('error', 'Jenis pelanggaran tidak dapat dihapus karena sudah digunakan pada catatan pelanggaran.');
        }

        $jenisPelanggaran->delete();

        return back()->with('success', 'Jenis pelanggaran berhasil dihapus.');
    }

    private function validateJenisPelanggaran(Request $request, ?JenisPelanggaran $jenisPelanggaran = null): array
    {
        $uniqueNama = 'unique:jenis_pelanggarans,nama' . ($jenisPelanggaran ? ',' . $jenisPelanggaran->id : '');

        return $request->validate([
            'nama' => "required|string|max:255|{$uniqueNama}",
            'poin' => 'required|integer|min:1|max:65535',
        ], [
            'nama.required' => 'Nama pelanggaran wajib diisi.',
            'nama.unique'   => 'Nama jenis pelanggaran sudah ada.',
            'poin.required' => 'Poin pelanggaran wajib diisi.',
            'poin.integer'  => 'Poin harus berupa angka bulat.',
            'poin.min'      => 'Poin minimal bernilai 1.',
        ]);
    }
}
