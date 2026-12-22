<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $siswas = Siswa::withSum('pelanggarans', 'poin')
            ->when($request->q, fn ($query, $q) => $query
                ->where('nama', 'like', "%{$q}%")
                ->orWhere('nis', 'like', "%{$q}%"))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('siswa.index', compact('siswas'));
    }

    public function create()
    {
        return view('siswa.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateSiswa($request);

        Siswa::create($data);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show(Siswa $siswa)
    {
        $siswa->load('pelanggarans.jenisPelanggaran');
        $totalPoin = $siswa->pelanggarans->sum('poin');

        return view('siswa.show', compact('siswa', 'totalPoin'));
    }

    public function edit(Siswa $siswa)
    {
        return view('siswa.edit', compact('siswa'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $data = $this->validateSiswa($request, $siswa);

        $siswa->update($data);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    private function validateSiswa(Request $request, ?Siswa $siswa = null): array
    {
        $uniqueNis = 'unique:siswas,nis' . ($siswa ? ',' . $siswa->id : '');

        return $request->validate([
            'nis'     => "required|string|max:20|{$uniqueNis}",
            'nama'    => 'required|string|max:255',
            'kelas'   => 'required|string|max:20',
            'no_ortu' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
        ], [
            'no_ortu.required' => 'Nomor orang tua wajib diisi.',
            'no_ortu.regex'    => 'Format nomor orang tua hanya boleh berisi angka, spasi, +, -, atau tanda kurung.',
        ]);
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }
}