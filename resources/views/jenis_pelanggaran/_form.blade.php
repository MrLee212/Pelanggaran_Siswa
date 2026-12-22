@csrf
<div class="mb-3">
    <label class="form-label">Nama Pelanggaran</label>
    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $jenisPelanggaran->nama ?? '') }}" placeholder="Contoh: Membawa HP saat ujian" required>
    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Poin</label>
    <input type="number" name="poin" min="1" max="65535" class="form-control @error('poin') is-invalid @enderror"
           value="{{ old('poin', $jenisPelanggaran->poin ?? '') }}" placeholder="Contoh: 15" required>
    @error('poin') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<button class="btn btn-primary">Simpan</button>
<a href="{{ route('jenis-pelanggaran.index') }}" class="btn btn-secondary">Batal</a>
