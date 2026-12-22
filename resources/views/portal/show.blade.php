@extends('layouts.portal')
@section('title', 'Detail Poin - ' . $siswa->nama)

@section('content')
@php
    $warna = $totalPoin >= 75 ? 'danger' : ($totalPoin >= 40 ? 'warning' : 'success');
@endphp

<div class="card card-body mb-3 shadow-sm">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
        <div>
            <h4 class="mb-1">{{ $siswa->nama }}</h4>
            <div class="text-muted">NIS {{ $siswa->nis }} | Kelas {{ $siswa->kelas }}</div>
        </div>
        <div class="text-md-end">
            <div class="small text-muted">Total Poin Pelanggaran</div>
            <span class="badge fs-5 text-bg-{{ $warna }}">{{ $totalPoin }} Poin</span>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">Riwayat Pelanggaran</div>
    <table class="table table-striped mb-0">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Pelanggaran</th>
                <th>Poin</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($siswa->pelanggarans as $p)
            <tr>
                <td>{{ $p->tanggal->format('d/m/Y') }}</td>
                <td>{{ $p->label_pelanggaran }}</td>
                <td><span class="badge text-bg-secondary">{{ $p->poin }}</span></td>
                <td>{{ $p->keterangan ?? '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center text-muted py-4">Siswa ini belum memiliki catatan pelanggaran.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

<a href="{{ route('portal.index', ['q' => $siswa->nama]) }}" class="btn btn-secondary mt-3">Kembali ke Pencarian</a>
@endsection
