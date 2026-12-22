@extends('layouts.app')
@section('title', 'Jenis Pelanggaran')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Jenis Pelanggaran</h4>
    <a href="{{ route('jenis-pelanggaran.create') }}" class="btn btn-primary">+ Tambah Jenis Pelanggaran</a>
</div>

<div class="card">
    <table class="table table-striped mb-0">
        <thead>
            <tr>
                <th>Nama Pelanggaran</th>
                <th>Poin</th>
                <th>Dipakai</th>
                <th class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($jenisPelanggarans as $j)
            <tr>
                <td>{{ $j->nama }}</td>
                <td><span class="badge text-bg-secondary">{{ $j->poin }}</span></td>
                <td>{{ $j->pelanggarans_count }} kali</td>
                <td class="text-end">
                    <a href="{{ route('jenis-pelanggaran.edit', $j) }}" class="btn btn-sm btn-warning">Ubah</a>
                    <form action="{{ route('jenis-pelanggaran.destroy', $j) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Hapus jenis pelanggaran ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted">Belum ada data jenis pelanggaran.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $jenisPelanggarans->links() }}</div>
@endsection
