@extends('layouts.portal')
@section('title', 'Cek Poin Pelanggaran Siswa')

@section('content')
<div class="card card-body mb-4 shadow-sm">
    <h4 class="mb-2">Cek Poin Pelanggaran Siswa</h4>
    <p class="text-muted mb-3">Cari nama siswa untuk melihat total poin dan riwayat pelanggaran.</p>

    <form method="GET" action="{{ route('portal.index') }}">
        <div class="input-group">
            <input type="text" name="q" class="form-control" placeholder="Cari nama siswa..."
                   value="{{ $q }}" autofocus>
            <button class="btn btn-primary" type="submit">Cari</button>
            @if ($q !== '')
                <a href="{{ route('portal.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>
</div>

@if ($siswas !== null)
    <div class="card shadow-sm">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Total Poin</th>
                    <th class="text-end">Detail</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($siswas as $siswa)
                @php
                    $poin = (int) $siswa->pelanggarans_sum_poin;
                    $warna = $poin >= 75 ? 'danger' : ($poin >= 40 ? 'warning' : 'success');
                @endphp
                <tr>
                    <td>{{ $siswa->nis }}</td>
                    <td>{{ $siswa->nama }}</td>
                    <td>{{ $siswa->kelas }}</td>
                    <td><span class="badge text-bg-{{ $warna }}">{{ $poin }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('portal.show', $siswa) }}" class="btn btn-sm btn-outline-primary">Lihat Poin</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        Siswa dengan nama "{{ $q }}" tidak ditemukan.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">{{ $siswas->links() }}</div>
@endif
@endsection
