@csrf
<div class="mb-3">
    <label class="form-label">NIS</label>
    <input type="text" name="nis" class="form-control @error('nis') is-invalid @enderror"
           value="{{ old('nis', $siswa->nis ?? '') }}">
    @error('nis') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Nama</label>
    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $siswa->nama ?? '') }}">
    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Kelas</label>
    <input type="text" name="kelas" class="form-control @error('kelas') is-invalid @enderror"
           value="{{ old('kelas', $siswa->kelas ?? '') }}" placeholder="Contoh: X RPL 1">
    @error('kelas') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Nomor Orang Tua</label>
    <input type="text" name="no_ortu" class="form-control @error('no_ortu') is-invalid @enderror"
           value="{{ old('no_ortu', $siswa->no_ortu ?? '') }}" placeholder="Contoh: 081234567890" required>
    @error('no_ortu') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<button class="btn btn-primary">Simpan</button>
<a href="{{ route('siswa.index') }}" class="btn btn-secondary">Batal</a>