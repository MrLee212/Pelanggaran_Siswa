<?php

namespace App\Http\Controllers;

use App\Models\JenisPelanggaran;
use App\Models\Pelanggaran;
use App\Models\Siswa;
use Illuminate\Http\Request;

class PelanggaranController extends Controller
{
    public function index()
    {
        $pelanggarans = Pelanggaran::with(['siswa', 'jenisPelanggaran'])
            ->latest('tanggal')
            ->latest('id')
            ->paginate(10);

        return view('pelanggaran.index', compact('pelanggarans'));
    }

    public function create()
    {
        $siswas = Siswa::orderBy('nama')->get();
        $jenis  = JenisPelanggaran::orderBy('nama')->get();

        return view('pelanggaran.create', compact('siswas', 'jenis'));
    }

    public function store(Request $request)
    {
        $isCustom = $request->input('jenis_pelanggaran_id') === 'custom';

        $rules = [
            'siswa_id'   => 'required|exists:siswas,id',
            'tanggal'    => 'required|date',
            'keterangan' => 'nullable|string|max:500',
        ];

        if ($isCustom) {
            $rules['nama_pelanggaran'] = 'required|string|max:255';
            $rules['poin']             = 'required|integer|min:1|max:65535';
            $rules['simpan_jenis']     = 'nullable|boolean';
        } else {
            $rules['jenis_pelanggaran_id'] = 'required|exists:jenis_pelanggarans,id';
            $rules['poin']                 = 'nullable|integer|min:1|max:65535';
        }

        $data = $request->validate($rules, [
            'nama_pelanggaran.required' => 'Nama pelanggaran custom wajib diisi.',
            'poin.required'             => 'Poin pelanggaran wajib diisi.',
            'poin.integer'              => 'Poin harus berupa angka bulat.',
            'poin.min'                  => 'Poin minimal bernilai 1.',
        ]);

        if ($isCustom) {
            if ($request->boolean('simpan_jenis')) {
                $jenis = JenisPelanggaran::firstOrCreate(
                    ['nama' => $data['nama_pelanggaran']],
                    ['poin' => $data['poin']]
                );
                $data['jenis_pelanggaran_id'] = $jenis->id;
                $data['nama_pelanggaran']     = null;
            } else {
                $data['jenis_pelanggaran_id'] = null;
            }
            unset($data['simpan_jenis']);
        } else {
            $jenis = JenisPelanggaran::findOrFail($data['jenis_pelanggaran_id']);
            $data['poin']             = $data['poin'] ?? $jenis->poin;
            $data['nama_pelanggaran'] = null;
        }

        Pelanggaran::create($data);

        return redirect()->route('pelanggaran.index')->with('success', 'Pelanggaran berhasil dicatat.');
    }

    public function destroy(Pelanggaran $pelanggaran)
    {
        $pelanggaran->delete();

        return back()->with('success', 'Data pelanggaran berhasil dihapus.');
    }
}