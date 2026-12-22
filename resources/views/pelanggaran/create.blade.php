@extends('layouts.app')
@section('title', 'Catat Pelanggaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Catat Pelanggaran</h4>
    <a href="{{ route('jenis-pelanggaran.index') }}" class="btn btn-sm btn-outline-primary">Kelola Jenis Pelanggaran</a>
</div>
<div class="card card-body">
    <form action="{{ route('pelanggaran.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Siswa</label>
            <select name="siswa_id" class="form-select @error('siswa_id') is-invalid @enderror">
                <option value="">-- Pilih siswa --</option>
                @foreach ($siswas as $s)
                    <option value="{{ $s->id }}" @selected(old('siswa_id') == $s->id)>
                        {{ $s->nama }} ({{ $s->kelas }})
                    </option>
                @endforeach
            </select>
            @error('siswa_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Pelanggaran</label>
            <select name="jenis_pelanggaran_id" id="jenis_pelanggaran_id"
                    class="form-select @error('jenis_pelanggaran_id') is-invalid @enderror">
                <option value="">-- Pilih jenis --</option>
                @foreach ($jenis as $j)
                    <option value="{{ $j->id }}" data-poin="{{ $j->poin }}"
                            @selected(old('jenis_pelanggaran_id') == $j->id)>
                        {{ $j->nama }} ({{ $j->poin }} poin)
                    </option>
                @endforeach
                <option value="custom" @selected(old('jenis_pelanggaran_id') === 'custom')>
                    + Pelanggaran Custom (isi nama &amp; poin sendiri)
                </option>
            </select>
            @error('jenis_pelanggaran_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div id="custom-pelanggaran-wrapper" class="{{ old('jenis_pelanggaran_id') === 'custom' ? '' : 'd-none' }}">
            <div class="mb-3">
                <label class="form-label">Nama Pelanggaran Custom</label>
                <input type="text" name="nama_pelanggaran" id="nama_pelanggaran"
                       class="form-control @error('nama_pelanggaran') is-invalid @enderror"
                       value="{{ old('nama_pelanggaran') }}"
                       placeholder="Contoh: Membawa barang terlarang">
                @error('nama_pelanggaran') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="simpan_jenis" value="1"
                       id="simpan_jenis" @checked(old('simpan_jenis'))>
                <label class="form-check-label" for="simpan_jenis">
                    Simpan ke daftar Jenis Pelanggaran agar bisa dipilih lagi nanti
                </label>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Poin</label>
            <input type="number" name="poin" id="poin" min="1" max="65535"
                   class="form-control @error('poin') is-invalid @enderror"
                   value="{{ old('poin') }}"
                   placeholder="Otomatis terisi sesuai jenis, atau ubah sesuai kebutuhan">
            @error('poin') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror"
                   value="{{ old('tanggal', now()->toDateString()) }}">
            @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Keterangan (opsional)</label>
            <textarea name="keterangan" rows="3" class="form-control">{{ old('keterangan') }}</textarea>
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('pelanggaran.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectJenis = document.getElementById('jenis_pelanggaran_id');
    const customWrapper = document.getElementById('custom-pelanggaran-wrapper');
    const namaInput = document.getElementById('nama_pelanggaran');
    const poinInput = document.getElementById('poin');

    function syncFields(isInitial) {
        const selectedOption = selectJenis.options[selectJenis.selectedIndex];
        const value = selectJenis.value;
        const isCustom = value === 'custom';

        customWrapper.classList.toggle('d-none', !isCustom);
        namaInput.required = isCustom;

        if (isInitial) {
            if (!isCustom && !poinInput.value && selectedOption && selectedOption.dataset.poin) {
                poinInput.value = selectedOption.dataset.poin;
            }
            return;
        }

        if (isCustom) {
            poinInput.value = '';
            poinInput.required = true;
            namaInput.focus();
        } else if (selectedOption && selectedOption.dataset.poin) {
            poinInput.value = selectedOption.dataset.poin;
            poinInput.required = true;
        } else {
            poinInput.value = '';
            poinInput.required = false;
        }
    }

    selectJenis.addEventListener('change', function () {
        syncFields(false);
    });

    syncFields(true);
});
</script>
@endsection
