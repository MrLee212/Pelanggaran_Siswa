<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $siswas = null;

        if ($q !== '') {
            $siswas = Siswa::withSum('pelanggarans', 'poin')
                ->where('nama', 'like', "%{$q}%")
                ->orderBy('nama')
                ->paginate(10)
                ->withQueryString();
        }

        return view('portal.index', compact('siswas', 'q'));
    }

    public function show(Siswa $siswa)
    {
        $siswa->load(['pelanggarans' => fn ($query) => $query->latest('tanggal')->latest('id'), 'pelanggarans.jenisPelanggaran']);
        $totalPoin = $siswa->pelanggarans->sum('poin');

        return view('portal.show', compact('siswa', 'totalPoin'));
    }
}
