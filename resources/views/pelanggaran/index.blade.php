@extends('layouts.app')
@section('title', 'Data Pelanggaran')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Data Pelanggaran</h4>
    <a href="{{ route('pelanggaran.create') }}" class="btn btn-primary">+ Catat Pelanggaran</a>
</div>

<div class="card">
    <table class="table table-striped mb-0">
        <thead>
            <tr><th>Tanggal</th><th>Siswa</th><th>Kelas</th><th>Pelanggaran</th><th>Poin</th><th></th></tr>
        </thead>
        <tbody>
        @forelse ($pelanggarans as $p)
            <tr>
                <td>{{ $p->tanggal->format('d/m/Y') }}</td>
                <td>{{ $p->siswa->nama }}</td>
                <td>{{ $p->siswa->kelas }}</td>
                <td>
                    {{ $p->label_pelanggaran }}
                    @if ($p->nama_pelanggaran)
                        <span class="badge text-bg-secondary">Custom</span>
                    @endif
                </td>
                <td>{{ $p->poin }}</td>
                <td class="text-end">
                    <form action="{{ route('pelanggaran.destroy', $p) }}" method="POST"
                          onsubmit="return confirm('Hapus data pelanggaran ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">Belum ada pelanggaran tercatat.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $pelanggarans->links() }}</div>
@endsection