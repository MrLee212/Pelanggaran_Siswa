@extends('layouts.app')
@section('title', 'Data Siswa')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Data Siswa</h4>
    <a href="{{ route('siswa.create') }}" class="btn btn-primary">+ Tambah Siswa</a>
</div>

<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="q" class="form-control" placeholder="Cari nama atau NIS" value="{{ request('q') }}">
        <button class="btn btn-outline-secondary">Cari</button>
    </div>
</form>

<div class="card">
    <table class="table table-striped mb-0">
        <thead>
            <tr>
                <th>NIS</th><th>Nama</th><th>Kelas</th><th>No. Orang Tua</th><th>Total Poin</th><th class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($siswas as $siswa)
            @phpgit
                $poin = (int) $siswa->pelanggarans_sum_poin;
                $warna = $poin >= 75 ? 'danger' : ($poin >= 40 ? 'warning' : 'success');
            @endphp
            <tr>
                <td>{{ $siswa->nis }}</td>
                <td>{{ $siswa->nama }}</td>
                <td>{{ $siswa->kelas }}</td>
                <td>{{ $siswa->no_ortu ?: '-' }}</td>
                <td><span class="badge text-bg-{{ $warna }}">{{ $poin }}</span></td>
                <td class="text-end">
                    <a href="{{ route('siswa.show', $siswa) }}" class="btn btn-sm btn-info">Riwayat</a>
                    <a href="{{ route('siswa.edit', $siswa) }}" class="btn btn-sm btn-warning">Ubah</a>
                    <form action="{{ route('siswa.destroy', $siswa) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Hapus siswa beserta seluruh pelanggarannya?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">Belum ada data siswa.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $siswas->links() }}</div>
@endsection