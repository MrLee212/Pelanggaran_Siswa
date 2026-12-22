@extends('layouts.app')
@section('title', 'Riwayat Pelanggaran')

@section('content')
<div class="card card-body mb-3">
    <h5 class="mb-1">{{ $siswa->nama }}</h5>
    <div class="text-muted">NIS {{ $siswa->nis }} | Kelas {{ $siswa->kelas }} | No. Orang Tua: {{ $siswa->no_ortu ?: '-' }}</div>
    <div class="mt-2">Total poin: <strong>{{ $totalPoin }}</strong></div>
</div>

<div class="card">
    <table class="table mb-0">
        <thead>
            <tr><th>Tanggal</th><th>Pelanggaran</th><th>Poin</th><th>Keterangan</th><th></th></tr>
        </thead>
        <tbody>
        @forelse ($siswa->pelanggarans->sortByDesc('tanggal') as $p)
            <tr>
                <td>{{ $p->tanggal->format('d/m/Y') }}</td>
                <td>
                    {{ $p->label_pelanggaran }}
                    @if ($p->nama_pelanggaran)
                        <span class="badge text-bg-secondary">Custom</span>
                    @endif
                </td>
                <td>{{ $p->poin }}</td>
                <td>{{ $p->keterangan ?? '-' }}</td>
                <td class="text-end">
                    <form action="{{ route('pelanggaran.destroy', $p) }}" method="POST"
                          onsubmit="return confirm('Hapus data pelanggaran ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted">Siswa ini belum memiliki pelanggaran.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<a href="{{ route('siswa.index') }}" class="btn btn-secondary mt-3">Kembali</a>
@endsection